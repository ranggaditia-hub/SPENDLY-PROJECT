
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

if (!isset($koneksi) || !($koneksi instanceof PDO)) {
    error_log('Spendly: Invalid database connection.');
    http_response_code(500);
    exit('Database connection unavailable.');
}

$userId = (int) $_SESSION['user_id'];

// ========================================
// 2. CSRF TOKEN
// ========================================

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ========================================
// 3. HELPER FUNCTIONS
// ========================================

function escape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function rupiah($amount): string
{
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function redirectWallet(string $url = 'mywallets.php'): void
{
    header('Location: ' . $url);
    exit;
}

function setFlash(string $type, string $message): void
{
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function walletNameLength(string $name): int
{
    return function_exists('mb_strlen')
        ? mb_strlen($name, 'UTF-8')
        : strlen($name);
}

function validateWalletName($name): string
{
    if (!is_string($name)) {
        throw new Exception('Invalid wallet name.');
    }

    $name = trim($name);

    if (
        $name === '' ||
        walletNameLength($name) > 100
    ) {
        throw new Exception('Wallet name must contain 1–100 characters.');
    }

    return $name;
}

function validateWalletType($type): string
{
    $allowedTypes = ['Cash', 'Bank', 'E-Wallet'];

    if (
        !is_string($type) ||
        !in_array($type, $allowedTypes, true)
    ) {
        throw new Exception('Invalid wallet type.');
    }

    return $type;
}

/**
 * NUMERIC(15,2):
 * Maximum 13 digits before decimal
 * Maximum 2 digits after decimal
 */
function validateBalance($amount): string
{
    if (!is_string($amount) && !is_numeric($amount)) {
        throw new Exception('Invalid balance.');
    }

    $amount = trim((string) $amount);

    if (!preg_match('/^\d{1,13}(\.\d{1,2})?$/D', $amount)) {
        throw new Exception('Balance must be between 0 and 9,999,999,999,999.99.');
    }

    $parts = explode('.', $amount);

    $whole = $parts[0];
    $decimal = $parts[1] ?? '';

    $decimal = str_pad($decimal, 2, '0');

    return $whole . '.' . $decimal;
}

function validWalletId($id): ?int
{
    $id = filter_var($id, FILTER_VALIDATE_INT);

    return ($id !== false && $id > 0) ? $id : null;
}

// ========================================
// 4. FLASH MESSAGE
// ========================================

$flashMessage = $_SESSION['flash_message'] ?? null;
unset($_SESSION['flash_message']);

// ========================================
// 5. PAGE STATE
// ========================================

$showAddWallet = (
    isset($_GET['add']) &&
    $_GET['add'] === 'true'
);

$editId = validWalletId($_GET['edit'] ?? null);
$deleteId = validWalletId($_GET['delete'] ?? null);

if ($editId !== null || $deleteId !== null) {
    $showAddWallet = false;
}

// ========================================
// 6. PROCESS POST REQUEST
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    $walletId = validWalletId($_POST['wallet_id'] ?? null);

    $submittedToken = $_POST['csrf_token'] ?? '';

    // CSRF VALIDATION

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        setFlash('danger', 'Invalid request. Please try again.');
        redirectWallet();
    }

    try {

        // ========================================
        // ADD WALLET
        // ========================================

        if ($action === 'add') {

            $walletName = validateWalletName(
                $_POST['wallet_name'] ?? null
            );

            $walletType = validateWalletType(
                $_POST['wallet_type'] ?? null
            );

            $balance = validateBalance(
                $_POST['balance'] ?? null
            );

            $koneksi->beginTransaction();

            // Lock user row to prevent concurrent wallet creation.

            $stmt = $koneksi->prepare("
                SELECT id
                FROM profile_user
                WHERE id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                ':user_id' => $userId
            ]);

            if (!$stmt->fetch()) {
                throw new Exception('User account not found.');
            }

            // Check wallet limit.

            $stmt = $koneksi->prepare("
                SELECT COUNT(*)
                FROM wallets
                WHERE user_id = :user_id
            ");

            $stmt->execute([
                ':user_id' => $userId
            ]);

            $walletCount = (int) $stmt->fetchColumn();

            if ($walletCount >= 4) {
                throw new Exception('Maximum 4 wallets reached.');
            }

            // Create wallet.

            $stmt = $koneksi->prepare("
                INSERT INTO wallets (
                    user_id,
                    wallet_name,
                    wallet_type,
                    balance
                )
                VALUES (
                    :user_id,
                    :wallet_name,
                    :wallet_type,
                    :balance
                )
            ");

            $stmt->execute([
                ':user_id' => $userId,
                ':wallet_name' => $walletName,
                ':wallet_type' => $walletType,
                ':balance' => $balance
            ]);

            $koneksi->commit();

            setFlash('success', 'Wallet successfully created!');
            redirectWallet();
        }

        // ========================================
        // EDIT WALLET
        // ========================================

        elseif ($action === 'edit') {

            if (!$walletId) {
                throw new Exception('Invalid wallet ID.');
            }

            $walletName = validateWalletName(
                $_POST['wallet_name'] ?? null
            );

            $walletType = validateWalletType(
                $_POST['wallet_type'] ?? null
            );

            // Lock and verify wallet ownership.

            $koneksi->beginTransaction();

            $stmt = $koneksi->prepare("
                SELECT id
                FROM wallets
                WHERE id = :wallet_id
                AND user_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                ':wallet_id' => $walletId,
                ':user_id' => $userId
            ]);

            if (!$stmt->fetch()) {
                throw new Exception('Wallet not found or access denied.');
            }

            // Only update wallet information.
            // Balance must be changed through transactions.

            $stmt = $koneksi->prepare("
                UPDATE wallets
                SET
                    wallet_name = :wallet_name,
                    wallet_type = :wallet_type
                WHERE id = :wallet_id
                AND user_id = :user_id
            ");

            $stmt->execute([
                ':wallet_name' => $walletName,
                ':wallet_type' => $walletType,
                ':wallet_id' => $walletId,
                ':user_id' => $userId
            ]);

            $koneksi->commit();

            setFlash('success', 'Wallet successfully updated!');
            redirectWallet();
        }

        // ========================================
        // DELETE WALLET
        // ========================================

        elseif ($action === 'delete') {

            if (!$walletId) {
                throw new Exception('Invalid wallet ID.');
            }

            $deletePassword = $_POST['delete_password'] ?? '';

            if (!is_string($deletePassword) || $deletePassword === '') {
                throw new Exception('Password is required.');
            }

            $koneksi->beginTransaction();

            // Lock wallet first.
            // Transaction creation should also lock this wallet.

            $stmt = $koneksi->prepare("
                SELECT id
                FROM wallets
                WHERE id = :wallet_id
                AND user_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                ':wallet_id' => $walletId,
                ':user_id' => $userId
            ]);

            if (!$stmt->fetch()) {
                throw new Exception('Wallet not found or access denied.');
            }

            // Verify account password.

            $stmt = $koneksi->prepare("
                SELECT password
                FROM profile_user
                WHERE id = :user_id
            ");

            $stmt->execute([
                ':user_id' => $userId
            ]);

            $user = $stmt->fetch();

            if (
                !$user ||
                !password_verify($deletePassword, $user['password'])
            ) {
                throw new Exception('Incorrect password. Wallet was not deleted.');
            }

            // Prevent deleting wallets with transaction history.

            $stmt = $koneksi->prepare("
                SELECT COUNT(*)
                FROM transactions
                WHERE wallet_id = :wallet_id
                AND user_id = :user_id
            ");

            $stmt->execute([
                ':wallet_id' => $walletId,
                ':user_id' => $userId
            ]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new Exception(
                    'This wallet has transaction history. It cannot be deleted.'
                );
            }

            // Safe to delete because no transactions exist.

            $stmt = $koneksi->prepare("
                DELETE FROM wallets
                WHERE id = :wallet_id
                AND user_id = :user_id
            ");

            $stmt->execute([
                ':wallet_id' => $walletId,
                ':user_id' => $userId
            ]);

            $koneksi->commit();

            setFlash('success', 'Wallet successfully deleted!');
            redirectWallet();
        }

        else {
            throw new Exception('Invalid wallet action.');
        }

    } catch (Throwable $e) {

        if ($koneksi->inTransaction()) {
            $koneksi->rollBack();
        }

        error_log('Spendly Wallet Error: ' . $e->getMessage());

        // Known validation errors can be shown to the user.
        // Unexpected database/runtime errors stay private.

        $knownErrors = [
            'Invalid wallet ID.',
            'Invalid wallet name.',
            'Wallet name must contain 1–100 characters.',
            'Invalid wallet type.',
            'Invalid balance.',
            'Balance must be between 0 and 9,999,999,999,999.99.',
            'Maximum 4 wallets reached.',
            'User account not found.',
            'Wallet not found or access denied.',
            'Password is required.',
            'Incorrect password. Wallet was not deleted.',
            'This wallet has transaction history. It cannot be deleted.',
            'Invalid wallet action.'
        ];

        $message = in_array($e->getMessage(), $knownErrors, true)
            ? $e->getMessage()
            : 'Unable to process wallet. Please try again.';

        setFlash('danger', $message);
        redirectWallet();
    }
}

// ========================================
// 7. GET WALLET DATA
// ========================================

$wallets = [];
$recentActivity = [];

$totalBalance = '0';
$totalWallets = 0;

$editWallet = null;
$deleteWallet = null;

$databaseError = false;

try {

    // GET WALLETS

    $stmt = $koneksi->prepare("
        SELECT
            id,
            wallet_name,
            wallet_type,
            balance
        FROM wallets
        WHERE user_id = :user_id
        ORDER BY created_at DESC, id DESC
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    $wallets = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $totalWallets = count($wallets);

    // Sum balance in the database to avoid PHP float accumulation.

    $stmt = $koneksi->prepare("
        SELECT COALESCE(SUM(balance), 0)
        FROM wallets
        WHERE user_id = :user_id
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    $totalBalance = $stmt->fetchColumn();

    // RECENT ACTIVITY

    $stmt = $koneksi->prepare("
        SELECT
            t.id,
            t.transaction_type,
            t.category,
            t.amount,
            t.description,
            t.transaction_date,
            w.wallet_name
        FROM transactions t
        INNER JOIN wallets w
            ON t.wallet_id = w.id
        WHERE t.user_id = :user_id
        ORDER BY
            t.transaction_date DESC,
            t.created_at DESC,
            t.id DESC
        LIMIT 5
    ");

    $stmt->execute([
        ':user_id' => $userId
    ]);

    $recentActivity = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // EDIT WALLET DATA

    if ($editId !== null) {

        $stmt = $koneksi->prepare("
            SELECT
                id,
                wallet_name,
                wallet_type,
                balance
            FROM wallets
            WHERE id = :id
            AND user_id = :user_id
            LIMIT 1
        ");

        $stmt->execute([
            ':id' => $editId,
            ':user_id' => $userId
        ]);

        $editWallet = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$editWallet) {
            $flashMessage = [
                'type' => 'danger',
                'message' => 'Wallet not found or access denied.'
            ];
        }
    }

    // DELETE WALLET DATA

    if ($deleteId !== null) {

        $stmt = $koneksi->prepare("
            SELECT
                id,
                wallet_name,
                wallet_type,
                balance
            FROM wallets
            WHERE id = :id
            AND user_id = :user_id
            LIMIT 1
        ");

        $stmt->execute([
            ':id' => $deleteId,
            ':user_id' => $userId
        ]);

        $deleteWallet = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$deleteWallet) {
            $flashMessage = [
                'type' => 'danger',
                'message' => 'Wallet not found or access denied.'
            ];
        }
    }

} catch (Throwable $e) {

    error_log('Spendly My Wallets Error: ' . $e->getMessage());

    $databaseError = true;
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Spendly | My Wallets</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="adminlte.css">

</head>

<body class="layout-fixed sidebar-expand-lg bg-light" data-bs-theme="light">

<div class="app-wrapper">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main class="app-main">

        <!-- PAGE HEADER -->

        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row align-items-center">

                    <div class="col-sm-6">

                        <h1 class="mb-1 fs-3 fw-bold">
                            My Wallets
                        </h1>

                        <p class="text-secondary mb-0">
                            Manajemen semua dompet dalam satu tempat.
                        </p>

                    </div>

                    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">

                        <?php if (!$databaseError && $totalWallets < 4 && !$editId && !$deleteId): ?>

                            <a href="mywallets.php?add=true"
                               class="btn text-white rounded-3 px-3"
                               style="background-color: #7828e8;">

                                <i class="bi bi-plus-lg me-2"></i>
                                Add Wallet

                            </a>

                        <?php elseif (!$databaseError && $totalWallets >= 4): ?>

                            <button class="btn btn-secondary rounded-3 px-3" disabled>
                                <i class="bi bi-plus-lg me-2"></i>
                                Maximum 4 wallets reached
                            </button>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <!-- FLASH MESSAGE -->

                <?php if ($flashMessage): ?>

                    <div class="alert alert-<?= escape($flashMessage['type']) ?> rounded-3">
                        <?= escape($flashMessage['message']) ?>
                    </div>

                <?php endif; ?>

                <?php if ($databaseError): ?>

                    <div class="alert alert-danger rounded-3">
                        Unable to load wallet data. Please try again later.
                    </div>

                <?php endif; ?>

                <!-- TOTAL BALANCE -->

                <div class="row mb-4">

                    <div class="col-lg-6 col-md-8 col-12">

                        <div class="card border-0 shadow-sm rounded-4"
                             style="background: linear-gradient(135deg, #7828e8, #a477ed);">

                            <div class="card-body p-4 text-white">

                                <div class="d-flex justify-content-between align-items-center">

                                    <div>

                                        <p class="mb-2 opacity-75">
                                            Total Wallet Balance
                                        </p>

                                        <h2 class="fw-bold mb-2">
                                            <?= rupiah($totalBalance) ?>
                                        </h2>

                                        <small class="opacity-75">
                                            <?= $totalWallets ?> Dompet Aktif
                                        </small>

                                    </div>

                                    <i class="bi bi-wallet2"
                                       style="font-size: 55px; opacity: 0.7;"></i>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ADD WALLET FORM -->

                <?php if (!$databaseError && $totalWallets < 4 && $showAddWallet && !$editId && !$deleteId): ?>

                    <div class="card border-0 shadow-sm rounded-4 mb-4">

                        <div class="card-header bg-white border-0 px-4 pt-4">

                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-plus-circle me-2" style="color: #7828e8;"></i>
                                Add New Wallet
                            </h5>

                            <p class="text-secondary small mb-0">
                                Create a new wallet to manage your money.
                            </p>

                        </div>

                        <div class="card-body px-4 pb-4">

                            <form action="mywallets.php" method="POST">

                                <input type="hidden" name="csrf_token"
                                       value="<?= escape($_SESSION['csrf_token']) ?>">

                                <input type="hidden" name="action" value="add">

                                <div class="row g-3">

                                    <div class="col-md-4">

                                        <label class="form-label fw-semibold">
                                            Wallet Name
                                        </label>

                                        <input type="text"
                                               name="wallet_name"
                                               class="form-control"
                                               placeholder="Example: Daily Expenses"
                                               maxlength="100"
                                               required>

                                    </div>

                                    <div class="col-md-4">

                                        <label class="form-label fw-semibold">
                                            Wallet Type
                                        </label>

                                        <select name="wallet_type" class="form-select" required>

                                            <option value="">Select Wallet Type</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="E-Wallet">E-Wallet</option>

                                        </select>

                                    </div>

                                    <div class="col-md-4">

                                        <label class="form-label fw-semibold">
                                            Initial Balance (Rp)
                                        </label>

                                        <input type="number"
                                               name="balance"
                                               class="form-control"
                                               placeholder="0"
                                               min="0"
                                               max="9999999999999.99"
                                               step="0.01"
                                               required>

                                    </div>

                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">

                                    <a href="mywallets.php"
                                       class="btn btn-light px-4 rounded-3">
                                        Cancel
                                    </a>

                                    <button type="submit"
                                            class="btn text-white px-4 rounded-3"
                                            style="background-color: #7828e8;">

                                        <i class="bi bi-plus-lg me-1"></i>
                                        Create Wallet

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                <?php endif; ?>

                <!-- EDIT WALLET FORM -->

                <?php if (!$databaseError && $editWallet): ?>

                    <div class="card border-0 shadow-sm rounded-4 mb-4">

                        <div class="card-header bg-white border-0 px-4 pt-4">

                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-pencil-square me-2" style="color: #7828e8;"></i>
                                Edit Wallet
                            </h5>

                            <p class="text-secondary small mb-0">
                                Update your wallet information.
                            </p>

                        </div>

                        <div class="card-body px-4 pb-4">

                            <form action="mywallets.php" method="POST">

                                <input type="hidden" name="csrf_token"
                                       value="<?= escape($_SESSION['csrf_token']) ?>">

                                <input type="hidden" name="action" value="edit">

                                <input type="hidden" name="wallet_id"
                                       value="<?= (int) $editWallet['id'] ?>">

                                <div class="row g-3">

                                    <div class="col-md-4">

                                        <label class="form-label fw-semibold">
                                            Wallet Name
                                        </label>

                                        <input type="text"
                                               name="wallet_name"
                                               class="form-control"
                                               value="<?= escape($editWallet['wallet_name']) ?>"
                                               maxlength="100"
                                               required>

                                    </div>

                                    <div class="col-md-4">

                                        <label class="form-label fw-semibold">
                                            Wallet Type
                                        </label>

                                        <select name="wallet_type" class="form-select" required>

                                            <?php foreach (['Cash', 'Bank', 'E-Wallet'] as $type): ?>

                                                <option value="<?= escape($type) ?>"
                                                    <?= $editWallet['wallet_type'] === $type ? 'selected' : '' ?>>

                                                    <?= escape($type) ?>

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                    </div>

                                    <div class="col-md-4">

                                        <label class="form-label fw-semibold">
                                            Current Balance
                                        </label>

                                        <input type="text"
                                               class="form-control bg-light"
                                               value="<?= escape(rupiah($editWallet['balance'])) ?>"
                                               readonly>

                                        <small class="text-secondary">
                                            Change balance through the Transactions page.
                                        </small>

                                    </div>

                                </div>

                                <div class="d-flex justify-content-end gap-2 mt-4">

                                    <a href="mywallets.php"
                                       class="btn btn-light px-4 rounded-3">
                                        Cancel
                                    </a>

                                    <button type="submit"
                                            class="btn text-white px-4 rounded-3"
                                            style="background-color: #7828e8;">

                                        <i class="bi bi-check-lg me-1"></i>
                                        Save Changes

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                <?php endif; ?>

                <!-- DELETE WALLET CONFIRMATION -->

                <?php if (!$databaseError && $deleteWallet): ?>

                    <div class="card border-0 shadow-sm rounded-4 mb-4">

                        <div class="card-header bg-white border-0 px-4 pt-4">

                            <h5 class="fw-bold mb-1 text-danger">
                                <i class="bi bi-trash me-2"></i>
                                Delete Wallet
                            </h5>

                            <p class="text-secondary small mb-0">
                                Confirm your password to delete this wallet.
                            </p>

                        </div>

                        <div class="card-body px-4 pb-4">

                            <div class="alert alert-warning rounded-3">

                                You are about to delete:

                                <strong>
                                    <?= escape($deleteWallet['wallet_name']) ?>
                                </strong>

                                <br>

                                This wallet cannot be deleted if it has transaction history.

                            </div>

                            <form action="mywallets.php" method="POST">

                                <input type="hidden" name="csrf_token"
                                       value="<?= escape($_SESSION['csrf_token']) ?>">

                                <input type="hidden" name="action" value="delete">

                                <input type="hidden" name="wallet_id"
                                       value="<?= (int) $deleteWallet['id'] ?>">

                                <div class="mb-3">

                                    <label class="form-label fw-semibold">
                                        Account Password
                                    </label>

                                    <input type="password"
                                           name="delete_password"
                                           class="form-control"
                                           placeholder="Enter your account password"
                                           autocomplete="current-password"
                                           required>

                                </div>

                                <div class="d-flex justify-content-end gap-2">

                                    <a href="mywallets.php"
                                       class="btn btn-light px-4 rounded-3">
                                        Cancel
                                    </a>

                                    <button type="submit"
                                            class="btn btn-danger px-4 rounded-3">

                                        <i class="bi bi-trash me-1"></i>
                                        Confirm Delete

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                <?php endif; ?>

                <!-- WALLET ACCOUNTS -->

                <div class="mb-3">

                    <h5 class="fw-bold mb-1">
                        My Wallet Accounts
                    </h5>

                    <p class="text-secondary mb-0 small">
                        Daftar dompet.
                    </p>

                </div>

                <div class="row g-3 mb-4">

                    <?php if (!$databaseError && $totalWallets > 0): ?>

                        <?php foreach ($wallets as $wallet): ?>

                            <div class="col-lg-3 col-md-6 col-12">

                                <div class="card border-0 shadow-sm rounded-4 h-100">

                                    <div class="card-body p-4">

                                        <div class="d-flex justify-content-between align-items-start mb-4">

                                            <a href="wallet_details.php?id=<?= (int) $wallet['id'] ?>"
                                               class="text-decoration-none text-dark flex-grow-1">

                                                <div class="rounded-3 p-2 d-inline-block"
                                                     style="background: #f0eaff;">

                                                    <i class="bi bi-wallet2 fs-4"
                                                       style="color: #7828e8;"></i>

                                                </div>

                                                <h6 class="fw-bold text-break mt-3 mb-1">
                                                    <?= escape($wallet['wallet_name']) ?>
                                                </h6>

                                                <h5 class="fw-bold mb-1">
                                                    <?= rupiah($wallet['balance']) ?>
                                                </h5>

                                                <small class="text-secondary">
                                                    <?= escape($wallet['wallet_type']) ?>
                                                </small>

                                            </a>

                                            <div class="d-flex gap-2">

                                                <a href="mywallets.php?edit=<?= (int) $wallet['id'] ?>"
                                                   class="btn btn-light btn-sm rounded-3"
                                                   title="Edit Wallet">

                                                    <i class="bi bi-pencil-square"
                                                       style="color: #7828e8;"></i>

                                                </a>

                                                <a href="mywallets.php?delete=<?= (int) $wallet['id'] ?>"
                                                   class="btn btn-light btn-sm rounded-3"
                                                   title="Delete Wallet">

                                                    <i class="bi bi-trash text-danger"></i>

                                                </a>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php elseif (!$databaseError): ?>

                        <div class="col-12">

                            <div class="card border-0 shadow-sm rounded-4">

                                <div class="card-body text-center py-5">

                                    <i class="bi bi-wallet2 text-secondary"
                                       style="font-size: 55px;"></i>

                                    <h5 class="fw-bold mt-3">
                                        No Wallet Yet
                                    </h5>

                                    <p class="text-secondary mb-0">
                                        Start by adding your first wallet.
                                    </p>

                                </div>

                            </div>

                        </div>

                    <?php endif; ?>

                </div>

                <!-- RECENT WALLET ACTIVITY -->

                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-header bg-white border-0 px-4 pt-4">

                        <h5 class="fw-bold mb-1">
                            Recent Wallet Activity
                        </h5>

                        <p class="text-secondary small mb-0">
                            Lima transaksi terbaru dari semua dompetmu.
                        </p>

                    </div>

                    <div class="card-body px-4">

                        <?php if (!$databaseError && count($recentActivity) > 0): ?>

                            <div class="table-responsive">

                                <table class="table align-middle mb-0">

                                    <thead>

                                        <tr class="text-secondary small">
                                            <th>TRANSACTION</th>
                                            <th>WALLET</th>
                                            <th>DATE</th>
                                            <th class="text-end">AMOUNT</th>
                                        </tr>

                                    </thead>

                                    <tbody>

                                        <?php foreach ($recentActivity as $activity): ?>

                                            <?php
                                            $isIncome = $activity['transaction_type'] === 'income';

                                            $amountColor = $isIncome
                                                ? 'text-success'
                                                : 'text-danger';

                                            $amountSign = $isIncome ? '+' : '-';

                                            $activityIcon = $isIncome
                                                ? 'bi-arrow-down-circle-fill'
                                                : 'bi-arrow-up-circle-fill';

                                            $description = trim(
                                                $activity['description'] ?? ''
                                            );
                                            ?>

                                            <tr>

                                                <td>

                                                    <div class="d-flex align-items-center gap-3">

                                                        <div class="rounded-3 p-2"
                                                             style="background: <?= $isIncome ? '#e8f7ed' : '#fdecec' ?>;">

                                                            <i class="bi <?= $activityIcon ?>"
                                                               style="color: <?= $isIncome ? '#198754' : '#dc3545' ?>; font-size: 20px;"></i>

                                                        </div>

                                                        <div>

                                                            <div class="fw-semibold">
                                                                <?= escape($activity['category']) ?>
                                                            </div>

                                                            <?php if ($description !== ''): ?>

                                                                <small class="text-secondary">
                                                                    <?= escape($description) ?>
                                                                </small>

                                                            <?php endif; ?>

                                                        </div>

                                                    </div>

                                                </td>

                                                <td>

                                                    <span class="badge rounded-pill"
                                                          style="background: #f0eaff; color: #7828e8;">

                                                        <i class="bi bi-wallet2 me-1"></i>
                                                        <?= escape($activity['wallet_name']) ?>

                                                    </span>

                                                </td>

                                                <td>

                                                    <small class="text-secondary">

                                                        <?= date(
                                                            'd M Y',
                                                            strtotime($activity['transaction_date'])
                                                        ) ?>

                                                    </small>

                                                </td>

                                                <td class="text-end">

                                                    <span class="fw-bold <?= $amountColor ?>">
                                                        <?= $amountSign . rupiah($activity['amount']) ?>
                                                    </span>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    </tbody>

                                </table>

                            </div>

                        <?php elseif (!$databaseError): ?>

                            <div class="text-center py-4">

                                <i class="bi bi-clock-history text-secondary"
                                   style="font-size: 40px;"></i>

                                <h6 class="fw-bold mt-3">
                                    No Recent Activity
                                </h6>

                                <p class="text-secondary small mb-0">
                                    Your wallet transactions will appear here.
                                </p>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <?php include 'footer.php'; ?>

</div>

</body>
</html>
