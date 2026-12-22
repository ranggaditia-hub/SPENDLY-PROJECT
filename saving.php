
<?php
session_start();
require_once 'koneksi.php';

// ========================================
// 1. AUTHENTICATION
// ========================================

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$userId = (int) $_SESSION['user_id'];

if (!isset($koneksi) || !($koneksi instanceof PDO)) {
    error_log('Spendly: Invalid database connection.');
    exit('Database connection failed.');
}

// ========================================
// 2. CSRF TOKEN
// ========================================

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ========================================
// 3. HELPER
// ========================================

function rupiah($amount)
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function validMoney($value, $allowZero = false)
{
    if (!is_scalar($value) || $value === '' || !is_numeric($value)) {
        return false;
    }

    $amount = (float) $value;

    // DECIMAL(15,2) maximum
    $maximum = 9999999999999.99;

    if (!is_finite($amount) || $amount > $maximum) {
        return false;
    }

    return $allowZero ? $amount >= 0 : $amount > 0;
}

function validDate($date)
{
    if ($date === '') {
        return true;
    }

    $parsed = DateTime::createFromFormat('!Y-m-d', $date);

    return $parsed && $parsed->format('Y-m-d') === $date;
}

// ========================================
// 4. FLASH MESSAGE
// ========================================

$message = $_SESSION['flash_message'] ?? '';
$messageType = $_SESSION['flash_type'] ?? 'success';

unset($_SESSION['flash_message'], $_SESSION['flash_type']);

// ========================================
// 5. HANDLE FORM
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        empty($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }

    $action = $_POST['action'] ?? '';

    try {

        // ------------------------------------
        // CREATE SAVING GOAL
        // ------------------------------------

        if ($action === 'create_goal') {

            $name = trim($_POST['saving_name'] ?? '');
            $target = $_POST['target_amount'] ?? '';
            $current = $_POST['current_amount'] ?? '0';
            $date = trim($_POST['target_date'] ?? '');

            if (
                $name === '' ||
                mb_strlen($name) > 100 ||
                !validMoney($target) ||
                !validMoney($current, true) ||
                (float) $current > (float) $target ||
                !validDate($date)
            ) {
                $_SESSION['flash_message'] = 'Please enter valid saving information. Initial savings cannot exceed the target.';
                $_SESSION['flash_type'] = 'danger';

            } else {

                $stmt = $koneksi->prepare("
                    INSERT INTO savings (
                        user_id,
                        saving_name,
                        target_amount,
                        current_amount,
                        target_date
                    )
                    VALUES (
                        :user_id,
                        :saving_name,
                        :target_amount,
                        :current_amount,
                        :target_date
                    )
                ");

                $stmt->execute([
                    ':user_id' => $userId,
                    ':saving_name' => $name,
                    ':target_amount' => $target,
                    ':current_amount' => $current,
                    ':target_date' => $date !== '' ? $date : null
                ]);

                $_SESSION['flash_message'] = 'Saving goal created successfully!';
                $_SESSION['flash_type'] = 'success';
            }
        }

        // ------------------------------------
        // ADD MONEY
        // ------------------------------------

        elseif ($action === 'add_money') {

            $savingId = filter_var(
                $_POST['saving_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            $amount = $_POST['amount'] ?? '';

            if (!$savingId || !validMoney($amount)) {

                $_SESSION['flash_message'] = 'Please enter a valid saving goal and amount.';
                $_SESSION['flash_type'] = 'danger';

            } else {

                $koneksi->beginTransaction();

                // Lock the selected goal while updating it.
                $stmt = $koneksi->prepare("
                    SELECT id, current_amount, target_amount
                    FROM savings
                    WHERE id = :id
                    AND user_id = :user_id
                    FOR UPDATE
                ");

                $stmt->execute([
                    ':id' => $savingId,
                    ':user_id' => $userId
                ]);

                $goal = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$goal) {

                    $koneksi->rollBack();

                    $_SESSION['flash_message'] = 'Saving goal not found.';
                    $_SESSION['flash_type'] = 'danger';

                } else {

                    $current = (float) $goal['current_amount'];
                    $target = (float) $goal['target_amount'];
                    $addition = (float) $amount;

                    if ($current >= $target) {

                        $koneksi->rollBack();

                        $_SESSION['flash_message'] = 'This saving goal has already been completed.';
                        $_SESSION['flash_type'] = 'danger';

                    } elseif ($addition > ($target - $current)) {

                        $koneksi->rollBack();

                        $_SESSION['flash_message'] = 'Amount exceeds the remaining saving target.';
                        $_SESSION['flash_type'] = 'danger';

                    } else {

                        $update = $koneksi->prepare("
                            UPDATE savings
                            SET current_amount = current_amount + :amount
                            WHERE id = :id
                            AND user_id = :user_id
                        ");

                        $update->execute([
                            ':amount' => $amount,
                            ':id' => $savingId,
                            ':user_id' => $userId
                        ]);

                        $koneksi->commit();

                        $_SESSION['flash_message'] = 'Savings updated successfully!';
                        $_SESSION['flash_type'] = 'success';
                    }
                }
            }
        }

        // ------------------------------------
        // DELETE SAVING GOAL
        // ------------------------------------

        elseif ($action === 'delete_goal') {

            $savingId = filter_var(
                $_POST['saving_id'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$savingId) {

                $_SESSION['flash_message'] = 'Invalid saving goal.';
                $_SESSION['flash_type'] = 'danger';

            } else {

                $stmt = $koneksi->prepare("
                    DELETE FROM savings
                    WHERE id = :id
                    AND user_id = :user_id
                ");

                $stmt->execute([
                    ':id' => $savingId,
                    ':user_id' => $userId
                ]);

                if ($stmt->rowCount() > 0) {
                    $_SESSION['flash_message'] = 'Saving goal deleted successfully!';
                    $_SESSION['flash_type'] = 'success';
                } else {
                    $_SESSION['flash_message'] = 'Saving goal not found.';
                    $_SESSION['flash_type'] = 'danger';
                }
            }
        }

        else {
            $_SESSION['flash_message'] = 'Invalid action.';
            $_SESSION['flash_type'] = 'danger';
        }

    } catch (Throwable $e) {

        if ($koneksi->inTransaction()) {
            $koneksi->rollBack();
        }

        error_log('Spendly Savings Error: ' . $e->getMessage());

        $_SESSION['flash_message'] = 'Something went wrong. Please try again.';
        $_SESSION['flash_type'] = 'danger';
    }

    header('Location: saving.php');
    exit;
}

// ========================================
// 6. GET SAVINGS
// ========================================

$stmt = $koneksi->prepare("
    SELECT
        id,
        saving_name,
        target_amount,
        current_amount,
        target_date,
        created_at
    FROM savings
    WHERE user_id = :user_id
    ORDER BY created_at DESC, id DESC
");

$stmt->execute([
    ':user_id' => $userId
]);

$savings = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 7. SUMMARY
// ========================================

$totalSavings = 0;

foreach ($savings as $saving) {
    $totalSavings += (float) $saving['current_amount'];
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPENDLY | My Savings</title>

    <link rel="stylesheet" href="adminlte.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <style>

        .saving-purple {
            background: #7828e8;
            color: white;
        }

        .saving-purple:hover {
            background: #6420c5;
            color: white;
        }

        .saving-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #f3ebff;
            color: #7828e8;
            font-size: 24px;
        }

        .saving-card {
            border: 0;
            border-radius: 16px;
            transition: 0.2s;
        }

        .saving-card:hover {
            transform: translateY(-3px);
        }

        .saving-progress {
            height: 8px;
            background: #eee8f8;
        }

    </style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-light" data-bs-theme="light">

<div class="app-wrapper">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">

                <h1 class="fs-3 fw-bold mb-1">My Savings</h1>

                <p class="text-secondary mb-0">
                    Manajemen tabunganmu dan raih tujuan keuanganmu.
                </p>

            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- FLASH MESSAGE -->

                <?php if ($message): ?>

                    <div class="alert alert-<?= e($messageType); ?> alert-dismissible fade show">

                        <?= e($message); ?>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert"></button>

                    </div>

                <?php endif; ?>

                <!-- SAVINGS OVERVIEW -->

                <h5 class="fw-bold mb-3">Savings Overview</h5>

                <div class="row g-3 mb-4">

                    <div class="col-12">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-body p-4">

                                <i class="bi bi-piggy-bank fs-3"
                                   style="color:#7828e8;"></i>

                                <p class="text-secondary mt-3 mb-1">
                                    Total Savings
                                </p>

                                <h3 class="fw-bold mb-2">
                                    <?= rupiah($totalSavings); ?>
                                </h3>

                                <small class="text-success">
                                    <i class="bi bi-arrow-up"></i>
                                    Total Tabungan Terkumpul
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- GOALS HEADER -->

                <div class="d-flex justify-content-between align-items-center mb-3 mt-4">

                    <div>

                        <h5 class="fw-bold mb-1">
                            My Saving Goals
                        </h5>

                        <p class="text-secondary small mb-0">
                            Catat perkembangan tabunganmu.
                        </p>

                    </div>

                    <button class="btn saving-purple rounded-3 px-3"
                            data-bs-toggle="modal"
                            data-bs-target="#addGoalModal">

                        <i class="bi bi-plus-lg me-1"></i>
                        Add New Goal

                    </button>

                </div>

                <!-- SAVING GOALS -->

                <div class="row g-3 mb-4">

                    <?php if (empty($savings)): ?>

                        <div class="col-12">

                            <div class="card border-0 shadow-sm rounded-4">

                                <div class="card-body text-center py-5">

                                    <i class="bi bi-piggy-bank fs-1 text-secondary"></i>

                                    <h5 class="fw-bold mt-3">
                                        No Savings Yet
                                    </h5>

                                    <p class="text-secondary">
                                        Start creating your first saving goal.
                                    </p>

                                </div>

                            </div>

                        </div>

                    <?php else: ?>

                        <?php foreach ($savings as $saving): ?>

                            <?php

                            $target = (float) $saving['target_amount'];
                            $current = (float) $saving['current_amount'];

                            $progress = $target > 0
                                ? min(($current / $target) * 100, 100)
                                : 0;

                            $remaining = max($target - $current, 0);

                            $goalId = (int) $saving['id'];

                            $detailModal = 'detailModal' . $goalId;
                            $deleteModal = 'deleteModal' . $goalId;

                            $completed = $current >= $target;

                            ?>

                            <div class="col-lg-4 col-md-6 col-12">

                                <div class="card saving-card shadow-sm h-100">

                                    <div class="card-body p-4">

                                        <div class="d-flex justify-content-between mb-3">

                                            <div class="saving-icon">
                                                <i class="bi bi-piggy-bank"></i>
                                            </div>

                                            <span class="badge rounded-pill align-self-start"
                                                  style="background:#f3ebff;color:#7828e8;">

                                                <?= $completed ? 'Completed' : 'In Progress'; ?>

                                            </span>

                                        </div>

                                        <h6 class="fw-bold">
                                            <?= e($saving['saving_name']); ?>
                                        </h6>

                                        <p class="text-secondary small">
                                            Tujuan tabungan
                                        </p>

                                        <div class="d-flex justify-content-between mb-2">

                                            <small class="fw-semibold">
                                                <?= rupiah($current); ?>
                                            </small>

                                            <small class="text-secondary">
                                                <?= rupiah($target); ?>
                                            </small>

                                        </div>

                                        <div class="progress saving-progress rounded-pill mb-3">

                                            <div class="progress-bar rounded-pill"
                                                 role="progressbar"
                                                 aria-valuenow="<?= round($progress, 1); ?>"
                                                 aria-valuemin="0"
                                                 aria-valuemax="100"
                                                 style="width:<?= $progress; ?>%;background:#7828e8;">
                                            </div>

                                        </div>

                                        <div class="d-flex justify-content-between">

                                            <small class="text-success fw-semibold">
                                                <?= number_format($progress, 1); ?>% saved
                                            </small>

                                            <small class="text-secondary">

                                                <?= !empty($saving['target_date'])
                                                    ? 'Deadline: ' . date('M Y', strtotime($saving['target_date']))
                                                    : 'No deadline'; ?>

                                            </small>

                                        </div>

                                        <!-- ACTION BUTTONS -->

                                        <div class="d-flex gap-2 mt-3 flex-wrap">

                                            <button class="btn btn-sm saving-purple rounded-3 px-3"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#addMoneyModal"
                                                    <?= $completed ? 'disabled' : ''; ?>>

                                                <i class="bi bi-plus-circle me-1"></i>
                                                Add Money

                                            </button>

                                            <button class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#<?= $detailModal; ?>">

                                                View Details

                                            </button>

                                            <button class="btn btn-sm btn-outline-danger rounded-3"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#<?= $deleteModal; ?>">

                                                <i class="bi bi-trash"></i>

                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- DETAIL MODAL -->

                            <div class="modal fade"
                                 id="<?= $detailModal; ?>"
                                 tabindex="-1">

                                <div class="modal-dialog modal-dialog-centered">

                                    <div class="modal-content border-0 rounded-4">

                                        <div class="modal-header border-0">

                                            <h5 class="modal-title fw-bold">
                                                Saving Goal Details
                                            </h5>

                                            <button type="button"
                                                    class="btn-close"
                                                    data-bs-dismiss="modal"></button>

                                        </div>

                                        <div class="modal-body px-4">

                                            <div class="text-center mb-4">

                                                <div class="saving-icon mx-auto">
                                                    <i class="bi bi-piggy-bank"></i>
                                                </div>

                                                <h5 class="fw-bold mt-3 mb-1">
                                                    <?= e($saving['saving_name']); ?>
                                                </h5>

                                                <p class="text-secondary small">
                                                    Personal Saving Goal
                                                </p>

                                            </div>

                                            <div class="row g-3 mb-4">

                                                <div class="col-6">

                                                    <div class="p-3 rounded-3"
                                                         style="background:#f7f4fc;">

                                                        <small class="text-secondary">
                                                            Total Saved
                                                        </small>

                                                        <h6 class="fw-bold mt-1 mb-0">
                                                            <?= rupiah($current); ?>
                                                        </h6>

                                                    </div>

                                                </div>

                                                <div class="col-6">

                                                    <div class="p-3 rounded-3"
                                                         style="background:#f7f4fc;">

                                                        <small class="text-secondary">
                                                            Target Amount
                                                        </small>

                                                        <h6 class="fw-bold mt-1 mb-0">
                                                            <?= rupiah($target); ?>
                                                        </h6>

                                                    </div>

                                                </div>

                                            </div>

                                            <div class="mb-3">

                                                <div class="d-flex justify-content-between mb-2">

                                                    <span class="fw-semibold">
                                                        Saving Progress
                                                    </span>

                                                    <span class="fw-bold"
                                                          style="color:#7828e8;">

                                                        <?= number_format($progress, 1); ?>%

                                                    </span>

                                                </div>

                                                <div class="progress" style="height:10px;">

                                                    <div class="progress-bar"
                                                         style="width:<?= $progress; ?>%;background:#7828e8;">
                                                    </div>

                                                </div>

                                            </div>

                                            <div class="d-flex justify-content-between py-2 border-bottom">

                                                <span class="text-secondary">
                                                    Remaining Amount
                                                </span>

                                                <strong>
                                                    <?= rupiah($remaining); ?>
                                                </strong>

                                            </div>

                                            <div class="d-flex justify-content-between py-2">

                                                <span class="text-secondary">
                                                    Target Date
                                                </span>

                                                <strong>

                                                    <?= !empty($saving['target_date'])
                                                        ? date('d F Y', strtotime($saving['target_date']))
                                                        : 'Not set'; ?>

                                                </strong>

                                            </div>

                                        </div>

                                        <div class="modal-footer border-0">

                                            <button class="btn saving-purple rounded-3 px-4"
                                                    data-bs-dismiss="modal">
                                                Close
                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <!-- DELETE MODAL -->

                            <div class="modal fade"
                                 id="<?= $deleteModal; ?>"
                                 tabindex="-1">

                                <div class="modal-dialog modal-dialog-centered">

                                    <div class="modal-content border-0 rounded-4">

                                        <form method="POST" action="saving.php">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= e($_SESSION['csrf_token']); ?>">

                                            <input type="hidden"
                                                   name="action"
                                                   value="delete_goal">

                                            <input type="hidden"
                                                   name="saving_id"
                                                   value="<?= $goalId; ?>">

                                            <div class="modal-body text-center p-4">

                                                <i class="bi bi-exclamation-circle text-danger"
                                                   style="font-size:48px;"></i>

                                                <h5 class="fw-bold mt-3">
                                                    Delete Saving Goal?
                                                </h5>

                                                <p class="text-secondary mb-0">
                                                    Are you sure you want to delete
                                                    <strong><?= e($saving['saving_name']); ?></strong>?
                                                </p>

                                                <p class="text-danger small mt-2">
                                                    This action cannot be undone.
                                                </p>

                                            </div>

                                            <div class="modal-footer border-0 justify-content-center">

                                                <button type="button"
                                                        class="btn btn-light rounded-3 px-4"
                                                        data-bs-dismiss="modal">
                                                    Cancel
                                                </button>

                                                <button type="submit"
                                                        class="btn btn-danger rounded-3 px-4">
                                                    Delete Goal
                                                </button>

                                            </div>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </div>
        </div>

    </main>

    <?php include 'footer.php'; ?>

</div>

<!-- CREATE GOAL MODAL -->

<div class="modal fade" id="addGoalModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <form method="POST" action="saving.php">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e($_SESSION['csrf_token']); ?>">

                <input type="hidden"
                       name="action"
                       value="create_goal">

                <div class="modal-header border-0">

                    <h5 class="modal-title fw-bold">
                        Create Saving Goal
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Goal Name
                        </label>

                        <input type="text"
                               name="saving_name"
                               class="form-control"
                               maxlength="100"
                               placeholder="Example: Buy a New Laptop"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Target Amount (Rp)
                        </label>

                        <input type="number"
                               name="target_amount"
                               class="form-control"
                               min="0.01"
                               max="9999999999999.99"
                               step="0.01"
                               placeholder="Enter target amount"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Initial Savings (Rp)
                        </label>

                        <input type="number"
                               name="current_amount"
                               class="form-control"
                               min="0"
                               max="9999999999999.99"
                               step="0.01"
                               value="0"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Target Date
                        </label>

                        <input type="date"
                               name="target_date"
                               class="form-control">

                    </div>

                </div>

                <div class="modal-footer border-0">

                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn saving-purple">
                        Create Goal
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- ADD MONEY MODAL -->

<div class="modal fade" id="addMoneyModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <form method="POST" action="saving.php">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e($_SESSION['csrf_token']); ?>">

                <input type="hidden"
                       name="action"
                       value="add_money">

                <div class="modal-header border-0">

                    <h5 class="modal-title fw-bold">
                        Add Money to Savings
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Select Saving Goal
                        </label>

                        <select name="saving_id"
                                class="form-select"
                                required>

                            <option value="">
                                Choose your goal
                            </option>

                            <?php foreach ($savings as $saving): ?>

                                <?php if ((float) $saving['current_amount'] < (float) $saving['target_amount']): ?>

                                    <option value="<?= (int) $saving['id']; ?>">
                                        <?= e($saving['saving_name']); ?>
                                    </option>

                                <?php endif; ?>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Amount (Rp)
                        </label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               min="0.01"
                               max="9999999999999.99"
                               step="0.01"
                               placeholder="Enter amount"
                               required>

                    </div>

                    <small class="text-secondary">
                        This amount will be added manually and will not affect your wallet balance.
                    </small>

                </div>

                <div class="modal-footer border-0">

                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            class="btn saving-purple">
                        Add Money
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/adminlte.js"></script>

</body>
</html>
