
<?php
session_start();
require_once 'koneksi.php';

// ========================================
// 1. AUTHENTICATION & DATABASE
// ========================================

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];

if (!isset($koneksi) || !($koneksi instanceof PDO)) {
    error_log('Spendly: Database connection is not a valid PDO instance.');
    http_response_code(500);
    exit('Database connection error.');
}

// ========================================
// 2. CSRF TOKEN
// ========================================

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

// ========================================
// 3. HELPER FUNCTIONS
// ========================================

function escape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function postString($key, $default = '')
{
    if (!isset($_POST[$key]) || !is_scalar($_POST[$key])) {
        return $default;
    }

    return trim((string) $_POST[$key]);
}

function getCents($amount)
{
    $amount = trim((string) $amount);

    if (!preg_match('/^\d{1,13}(\.\d{1,2})?$/', $amount)) {
        throw new Exception('Invalid amount format.');
    }

    $parts = explode('.', $amount, 2);

    $whole = (int) $parts[0];

    $decimal = isset($parts[1])
        ? (int) str_pad($parts[1], 2, '0')
        : 0;

    return ($whole * 100) + $decimal;
}

function fromCents($cents)
{
    return number_format($cents / 100, 2, '.', '');
}

function rupiah($amount)
{
    $cents = getCents($amount);

    $rounded = intdiv($cents + 50, 100);

    return 'Rp' . number_format($rounded, 0, ',', '.');
}

function rupiahFromCents($cents)
{
    $rounded = intdiv(abs($cents) + 50, 100);

    $formatted = 'Rp' . number_format($rounded, 0, ',', '.');

    return $cents < 0 ? '-' . $formatted : $formatted;
}

function validDate($date)
{
    if (!is_string($date) || $date === '') {
        return false;
    }

    $parsed = DateTime::createFromFormat('!Y-m-d', $date);

    return $parsed !== false
        && $parsed->format('Y-m-d') === $date;
}

function validId($value)
{
    $id = filter_var($value, FILTER_VALIDATE_INT);

    return $id !== false && $id > 0 ? $id : false;
}

function setMessage($message, $type = 'success')
{
    $_SESSION['transaction_message'] = $message;

    $_SESSION['transaction_message_type'] =
        in_array($type, ['success', 'danger', 'warning'], true)
        ? $type
        : 'success';
}

function redirectPage($page = 1)
{
    $page = max(1, (int) $page);

    header('Location: transactions.php?page=' . $page);
    exit;
}

function handleError($exception)
{
    if ($exception instanceof PDOException) {
        error_log(
            'Spendly database error: ' . $exception->getMessage()
        );

        return 'A database error occurred. Please try again.';
    }

    error_log(
        'Spendly application error: ' . $exception->getMessage()
    );

    if ($exception instanceof Exception) {
        return $exception->getMessage();
    }

    return 'An unexpected error occurred. Please try again.';
}

function verifyCsrf($token, $sessionToken)
{
    return is_string($token)
        && is_string($sessionToken)
        && hash_equals($sessionToken, $token);
}

// ========================================
// 4. FLASH MESSAGE
// ========================================

$message = $_SESSION['transaction_message'] ?? '';

$messageType = $_SESSION['transaction_message_type'] ?? 'success';

unset(
    $_SESSION['transaction_message'],
    $_SESSION['transaction_message_type']
);

// ========================================
// 5. CATEGORY OPTIONS
// ========================================

$categories = [
    'Salary',
    'Business',
    'Allowance',
    'Bonus',
    'Food & Drinks',
    'Transportation',
    'Shopping',
    'Entertainment',
    'Bills',
    'Health',
    'Education',
    'Other'
];

// ========================================
// 6. INPUT VALIDATION
// ========================================

function validateTransactionInput($categories)
{
    $type = postString('transaction_type');

    $description = postString('description');

    $category = postString('category');

    $walletId = validId(postString('wallet_id'));

    $date = postString('transaction_date');

    $notes = postString('notes');

    $amountCents = getCents(postString('amount'));

    if (!in_array($type, ['income', 'expense'], true)) {
        throw new Exception('Please select a valid transaction type.');
    }

    if ($description === '' || mb_strlen($description) > 255) {
        throw new Exception('Description must contain 1–255 characters.');
    }

    if (!in_array($category, $categories, true)) {
        throw new Exception('Please select a valid category.');
    }

    if (!$walletId) {
        throw new Exception('Please select a valid wallet.');
    }

    if ($amountCents <= 0) {
        throw new Exception('Amount must be greater than zero.');
    }

    if (!validDate($date)) {
        throw new Exception('Please enter a valid transaction date.');
    }

    if (mb_strlen($notes) > 5000) {
        throw new Exception('Notes cannot exceed 5000 characters.');
    }

    return [
        'type' => $type,
        'description' => $description,
        'category' => $category,
        'wallet_id' => $walletId,
        'date' => $date,
        'notes' => $notes,
        'amount_cents' => $amountCents,
        'amount' => fromCents($amountCents)
    ];
}

// ========================================
// 7. TRANSACTION HANDLER
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrf(
        $_POST['csrf_token'] ?? null,
        $csrfToken
    )) {
        http_response_code(403);
        exit('Invalid or expired request token. Please refresh the page.');
    }

    $action = postString('action');

    // ====================================
    // ADD TRANSACTION
    // ====================================

    if ($action === 'add') {

        try {

            $data = validateTransactionInput($categories);

            $koneksi->beginTransaction();

            // Lock wallet and verify ownership.
            $stmt = $koneksi->prepare("
                SELECT id, balance
                FROM wallets
                WHERE id = :wallet_id
                AND user_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                'wallet_id' => $data['wallet_id'],
                'user_id' => $userId
            ]);

            $wallet = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$wallet) {
                throw new Exception('Selected wallet was not found.');
            }

            $currentBalance = getCents($wallet['balance']);

            // Prevent overspending.
            if (
                $data['type'] === 'expense'
                && $currentBalance < $data['amount_cents']
            ) {
                throw new Exception('Insufficient wallet balance.');
            }

            // Insert transaction.
            $stmt = $koneksi->prepare("
                INSERT INTO transactions (
                    user_id,
                    wallet_id,
                    transaction_type,
                    category,
                    amount,
                    description,
                    notes,
                    transaction_date
                )
                VALUES (
                    :user_id,
                    :wallet_id,
                    :type,
                    :category,
                    :amount,
                    :description,
                    :notes,
                    :transaction_date
                )
            ");

            $stmt->execute([
                'user_id' => $userId,
                'wallet_id' => $data['wallet_id'],
                'type' => $data['type'],
                'category' => $data['category'],
                'amount' => $data['amount'],
                'description' => $data['description'],
                'notes' => $data['notes'],
                'transaction_date' => $data['date']
            ]);

            // Update wallet balance.
            $change = $data['type'] === 'income'
                ? $data['amount_cents']
                : -$data['amount_cents'];

            $newBalance = $currentBalance + $change;

            $stmt = $koneksi->prepare("
                UPDATE wallets
                SET balance = :balance
                WHERE id = :wallet_id
                AND user_id = :user_id
            ");

            $stmt->execute([
                'balance' => fromCents($newBalance),
                'wallet_id' => $data['wallet_id'],
                'user_id' => $userId
            ]);

            $koneksi->commit();

            setMessage('Transaction added successfully.');

        } catch (Throwable $e) {

            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }

            setMessage(handleError($e), 'danger');
        }

        redirectPage();
    }

    // ====================================
    // EDIT TRANSACTION
    // ====================================

    if ($action === 'edit') {

        try {

            $transactionId = validId(
                postString('transaction_id')
            );

            if (!$transactionId) {
                throw new Exception('Invalid transaction ID.');
            }

            $data = validateTransactionInput($categories);

            $koneksi->beginTransaction();

            // Lock original transaction.
            $stmt = $koneksi->prepare("
                SELECT *
                FROM transactions
                WHERE id = :id
                AND user_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                'id' => $transactionId,
                'user_id' => $userId
            ]);

            $oldTransaction = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$oldTransaction) {
                throw new Exception('Transaction not found.');
            }

            $oldWalletId = (int) $oldTransaction['wallet_id'];

            // Lock affected wallets in consistent order.
            $walletIds = array_values(array_unique([
                $oldWalletId,
                (int) $data['wallet_id']
            ]));

            sort($walletIds, SORT_NUMERIC);

            $walletBalances = [];

            foreach ($walletIds as $walletId) {

                $stmt = $koneksi->prepare("
                    SELECT id, balance
                    FROM wallets
                    WHERE id = :id
                    AND user_id = :user_id
                    FOR UPDATE
                ");

                $stmt->execute([
                    'id' => $walletId,
                    'user_id' => $userId
                ]);

                $wallet = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$wallet) {
                    throw new Exception('A selected wallet was not found.');
                }

                $walletBalances[$walletId] =
                    getCents($wallet['balance']);
            }

            // Reverse original transaction.
            $oldAmount = getCents($oldTransaction['amount']);

            $oldChange =
                $oldTransaction['transaction_type'] === 'income'
                ? -$oldAmount
                : $oldAmount;

            $walletBalances[$oldWalletId] += $oldChange;

            // Apply edited transaction.
            $newChange = $data['type'] === 'income'
                ? $data['amount_cents']
                : -$data['amount_cents'];

            $walletBalances[$data['wallet_id']] += $newChange;

            // Validate every affected wallet.
            foreach ($walletBalances as $balance) {

                if ($balance < 0) {
                    throw new Exception(
                        'Insufficient wallet balance. This edit would make a wallet balance negative.'
                    );
                }
            }

            // Save updated wallet balances.
            foreach ($walletBalances as $walletId => $balance) {

                $stmt = $koneksi->prepare("
                    UPDATE wallets
                    SET balance = :balance
                    WHERE id = :id
                    AND user_id = :user_id
                ");

                $stmt->execute([
                    'balance' => fromCents($balance),
                    'id' => $walletId,
                    'user_id' => $userId
                ]);
            }

            // Update transaction record.
            $stmt = $koneksi->prepare("
                UPDATE transactions
                SET
                    wallet_id = :wallet_id,
                    transaction_type = :type,
                    category = :category,
                    amount = :amount,
                    description = :description,
                    notes = :notes,
                    transaction_date = :transaction_date
                WHERE id = :id
                AND user_id = :user_id
            ");

            $stmt->execute([
                'wallet_id' => $data['wallet_id'],
                'type' => $data['type'],
                'category' => $data['category'],
                'amount' => $data['amount'],
                'description' => $data['description'],
                'notes' => $data['notes'],
                'transaction_date' => $data['date'],
                'id' => $transactionId,
                'user_id' => $userId
            ]);

            $koneksi->commit();

            setMessage('Transaction updated successfully.');

        } catch (Throwable $e) {

            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }

            setMessage(handleError($e), 'danger');
        }

        redirectPage();
    }

    // ====================================
    // DELETE TRANSACTION
    // ====================================

    if ($action === 'delete') {

        try {

            $transactionId = validId(
                postString('transaction_id')
            );

            if (!$transactionId) {
                throw new Exception('Invalid transaction ID.');
            }

            $koneksi->beginTransaction();

            // Lock transaction.
            $stmt = $koneksi->prepare("
                SELECT *
                FROM transactions
                WHERE id = :id
                AND user_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                'id' => $transactionId,
                'user_id' => $userId
            ]);

            $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$transaction) {
                throw new Exception('Transaction not found.');
            }

            $walletId = (int) $transaction['wallet_id'];

            $amount = getCents($transaction['amount']);

            // Lock wallet.
            $stmt = $koneksi->prepare("
                SELECT id, balance
                FROM wallets
                WHERE id = :id
                AND user_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                'id' => $walletId,
                'user_id' => $userId
            ]);

            $wallet = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$wallet) {
                throw new Exception('Wallet not found.');
            }

            $currentBalance = getCents($wallet['balance']);

            // Reverse original transaction.
            $change =
                $transaction['transaction_type'] === 'income'
                ? -$amount
                : $amount;

            $newBalance = $currentBalance + $change;

            if ($newBalance < 0) {
                throw new Exception(
                    'Cannot delete this income transaction because the resulting wallet balance would be negative.'
                );
            }

            // Update wallet.
            $stmt = $koneksi->prepare("
                UPDATE wallets
                SET balance = :balance
                WHERE id = :id
                AND user_id = :user_id
            ");

            $stmt->execute([
                'balance' => fromCents($newBalance),
                'id' => $walletId,
                'user_id' => $userId
            ]);

            // Delete transaction.
            $stmt = $koneksi->prepare("
                DELETE FROM transactions
                WHERE id = :id
                AND user_id = :user_id
            ");

            $stmt->execute([
                'id' => $transactionId,
                'user_id' => $userId
            ]);

            $koneksi->commit();

            setMessage('Transaction deleted successfully.');

        } catch (Throwable $e) {

            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }

            setMessage(handleError($e), 'danger');
        }

        redirectPage();
    }

    // Unknown action.
    setMessage('Invalid transaction action.', 'danger');
    redirectPage();
}

// ========================================
// 8. GET WALLETS
// ========================================

$stmt = $koneksi->prepare("
    SELECT id, wallet_name, wallet_type, balance
    FROM wallets
    WHERE user_id = :user_id
    ORDER BY id ASC
");

$stmt->execute([
    'user_id' => $userId
]);

$wallets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 9. SUMMARY
// ========================================

$stmt = $koneksi->prepare("
    SELECT
        COALESCE(
            SUM(
                CASE
                    WHEN transaction_type = 'income'
                    THEN amount
                    ELSE 0
                END
            ), 0
        ) AS total_income,

        COALESCE(
            SUM(
                CASE
                    WHEN transaction_type = 'expense'
                    THEN amount
                    ELSE 0
                END
            ), 0
        ) AS total_expense,

        COUNT(*) AS total_transactions

    FROM transactions
    WHERE user_id = :user_id
");

$stmt->execute([
    'user_id' => $userId
]);

$summary = $stmt->fetch(PDO::FETCH_ASSOC);

$totalIncomeCents = getCents($summary['total_income']);

$totalExpenseCents = getCents($summary['total_expense']);

$netBalanceCents = $totalIncomeCents - $totalExpenseCents;

$totalTransactions = (int) $summary['total_transactions'];

// ========================================
// 10. PAGINATION
// ========================================

$perPage = 20;

$page = filter_input(
    INPUT_GET,
    'page',
    FILTER_VALIDATE_INT
);

$page = ($page && $page > 0) ? $page : 1;

$totalPages = max(
    1,
    (int) ceil($totalTransactions / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// ========================================
// 11. GET TRANSACTIONS
// ========================================

$stmt = $koneksi->prepare("
    SELECT
        t.*,
        w.wallet_name
    FROM transactions t
    INNER JOIN wallets w
        ON w.id = t.wallet_id
    WHERE t.user_id = :user_id
    ORDER BY
        t.transaction_date DESC,
        t.created_at DESC,
        t.id DESC
    LIMIT :limit
    OFFSET :offset
");

$stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPENDLY | Transactions</title>

    <link rel="stylesheet" href="adminlte.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-light" data-bs-theme="light">

<div class="app-wrapper">

    <?php include 'header.php'; ?>
    <?php include 'sidebar.php'; ?>

    <main class="app-main">

        <!-- PAGE HEADER -->

        <div class="app-content-header">
            <div class="container-fluid">

                <h3 class="mb-0">Transactions</h3>

                <p class="text-muted mb-0">
                    Manage and record your income and expenses.
                </p>

            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- FLASH MESSAGE -->

                <?php if ($message): ?>

                    <div class="alert alert-<?php echo escape($messageType); ?> alert-dismissible fade show">

                        <?php echo escape($message); ?>

                        <button type="button"
                                class="btn-close"
                                data-bs-dismiss="alert">
                        </button>

                    </div>

                <?php endif; ?>

                <!-- SUMMARY -->

                <div class="row g-3 mb-4">

                    <div class="col-xl-3 col-md-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="text-muted">Total Income</span>

                                    <i class="bi bi-wallet2 fs-4 text-success"></i>

                                </div>

                                <h4 class="fw-bold mb-1">
                                    <?php echo rupiahFromCents($totalIncomeCents); ?>
                                </h4>

                                <small class="text-muted">
                                    Total money received
                                </small>

                            </div>

                        </div>

                    </div>

                    <div class="col-xl-3 col-md-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="text-muted">Total Expense</span>

                                    <i class="bi bi-cart3 fs-4 text-danger"></i>

                                </div>

                                <h4 class="fw-bold mb-1">
                                    <?php echo rupiahFromCents($totalExpenseCents); ?>
                                </h4>

                                <small class="text-muted">
                                    Total money spent
                                </small>

                            </div>

                        </div>

                    </div>

                    <div class="col-xl-3 col-md-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="text-muted">Net Balance</span>

                                    <i class="bi bi-wallet-fill fs-4"
                                       style="color:#7828e8;">
                                    </i>

                                </div>

                                <h4 class="fw-bold mb-1">
                                    <?php echo rupiahFromCents($netBalanceCents); ?>
                                </h4>

                                <small class="text-muted">
                                    Income minus expenses
                                </small>

                            </div>

                        </div>

                    </div>

                    <div class="col-xl-3 col-md-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-3">

                                    <span class="text-muted">Total Transactions</span>

                                    <i class="bi bi-receipt fs-4 text-warning"></i>

                                </div>

                                <h4 class="fw-bold mb-1">
                                    <?php echo number_format($totalTransactions); ?>
                                </h4>

                                <small class="text-muted">
                                    Recorded transactions
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- HISTORY HEADER -->

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                    <div>

                        <h5 class="fw-bold mb-1">
                            Transaction History
                        </h5>

                        <p class="text-muted mb-0">
                            View and manage your transactions.
                        </p>

                    </div>

                    <button
                        class="btn text-white rounded-3 px-4"
                        style="background:#7828e8;"
                        data-bs-toggle="modal"
                        data-bs-target="#addTransactionModal"
                        <?php echo empty($wallets) ? 'disabled' : ''; ?>>

                        <i class="bi bi-plus-lg me-2"></i>
                        Add Transaction

                    </button>

                </div>

                <!-- TRANSACTION TABLE -->

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4">

                        <div class="table-responsive">

                            <table class="table align-middle">

                                <thead>

                                    <tr class="text-muted">

                                        <th>Description</th>
                                        <th>Category</th>
                                        <th>Wallet</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Type</th>
                                        <th class="text-center">Action</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php if (empty($transactions)): ?>

                                        <tr>

                                            <td colspan="7"
                                                class="text-center text-muted py-5">

                                                <i class="bi bi-receipt fs-2 d-block mb-2"></i>

                                                No transactions yet.

                                            </td>

                                        </tr>

                                    <?php else: ?>

                                        <?php foreach ($transactions as $transaction): ?>

                                            <tr>

                                                <td>

                                                    <div class="fw-semibold">
                                                        <?php echo escape($transaction['description']); ?>
                                                    </div>

                                                    <?php if (!empty($transaction['notes'])): ?>

                                                        <small class="text-muted">
                                                            <?php echo escape($transaction['notes']); ?>
                                                        </small>

                                                    <?php endif; ?>

                                                </td>

                                                <td>
                                                    <?php echo escape($transaction['category']); ?>
                                                </td>

                                                <td>
                                                    <?php echo escape($transaction['wallet_name']); ?>
                                                </td>

                                                <td>
                                                    <?php echo escape(
                                                        date(
                                                            'd M Y',
                                                            strtotime($transaction['transaction_date'])
                                                        )
                                                    ); ?>
                                                </td>

                                                <td class="fw-bold <?php echo $transaction['transaction_type'] === 'income' ? 'text-success' : 'text-danger'; ?>">

                                                    <?php echo $transaction['transaction_type'] === 'income' ? '+' : '-'; ?>

                                                    <?php echo rupiah($transaction['amount']); ?>

                                                </td>

                                                <td>

                                                    <?php if ($transaction['transaction_type'] === 'income'): ?>

                                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                                            Income
                                                        </span>

                                                    <?php else: ?>

                                                        <span class="badge rounded-pill bg-danger-subtle text-danger">
                                                            Expense
                                                        </span>

                                                    <?php endif; ?>

                                                </td>

                                                <td class="text-center">

                                                    <button
                                                        class="btn btn-sm btn-light text-primary me-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editModal<?php echo (int) $transaction['id']; ?>">

                                                        <i class="bi bi-pencil-square"></i>

                                                    </button>

                                                    <button
                                                        class="btn btn-sm btn-light text-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal<?php echo (int) $transaction['id']; ?>">

                                                        <i class="bi bi-trash"></i>

                                                    </button>

                                                </td>

                                            </tr>

                                        <?php endforeach; ?>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                        <!-- PAGINATION -->

                        <?php if ($totalPages > 1): ?>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

                                <small class="text-muted">

                                    Showing
                                    <?php echo $offset + 1; ?>
                                    –
                                    <?php echo min($offset + $perPage, $totalTransactions); ?>

                                    of
                                    <?php echo number_format($totalTransactions); ?>
                                    transactions

                                </small>

                                <nav aria-label="Transaction pagination">

                                    <ul class="pagination pagination-sm mb-0">

                                        <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">

                                            <a class="page-link"
                                               href="transactions.php?page=<?php echo max(1, $page - 1); ?>">

                                                Previous

                                            </a>

                                        </li>

                                        <?php
                                        $startPage = max(1, $page - 2);
                                        $endPage = min($totalPages, $page + 2);
                                        ?>

                                        <?php for ($i = $startPage; $i <= $endPage; $i++): ?>

                                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">

                                                <a class="page-link"
                                                   href="transactions.php?page=<?php echo $i; ?>">

                                                    <?php echo $i; ?>

                                                </a>

                                            </li>

                                        <?php endfor; ?>

                                        <li class="page-item <?php echo $page >= $totalPages ? 'disabled' : ''; ?>">

                                            <a class="page-link"
                                               href="transactions.php?page=<?php echo min($totalPages, $page + 1); ?>">

                                                Next

                                            </a>

                                        </li>

                                    </ul>

                                </nav>

                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>
        </div>

    </main>

    <?php include 'footer.php'; ?>

</div>

<!-- ========================================
     ADD TRANSACTION MODAL
======================================== -->

<div class="modal fade" id="addTransactionModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow">

            <form method="POST">

                <div class="modal-header border-0 px-4 pt-4">

                    <div>

                        <h5 class="modal-title fw-bold">
                            Add Transaction
                        </h5>

                        <p class="text-muted small mb-0">
                            Record your income or expense.
                        </p>

                    </div>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body px-4 pb-4">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?php echo escape($csrfToken); ?>">

                    <input type="hidden"
                           name="action"
                           value="add">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Transaction Type
                        </label>

                        <select name="transaction_type"
                                class="form-select"
                                required>

                            <option value="">Choose type</option>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Description
                        </label>

                        <input
                            type="text"
                            name="description"
                            class="form-control"
                            placeholder="e.g. Monthly salary"
                            maxlength="255"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Amount (Rp)
                        </label>

                        <input
                            type="number"
                            name="amount"
                            class="form-control"
                            placeholder="Enter amount"
                            min="0.01"
                            max="9999999999999.99"
                            step="0.01"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Category
                        </label>

                        <select name="category"
                                class="form-select"
                                required>

                            <option value="">Choose category</option>

                            <?php foreach ($categories as $category): ?>

                                <option value="<?php echo escape($category); ?>">
                                    <?php echo escape($category); ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Wallet
                        </label>

                        <select name="wallet_id"
                                class="form-select"
                                required>

                            <option value="">Choose wallet</option>

                            <?php foreach ($wallets as $wallet): ?>

                                <option value="<?php echo (int) $wallet['id']; ?>">

                                    <?php echo escape($wallet['wallet_name']); ?>

                                    (<?php echo rupiah($wallet['balance']); ?>)

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (empty($wallets)): ?>

                            <small class="text-danger">
                                You need to create a wallet first.
                            </small>

                        <?php endif; ?>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Date
                        </label>

                        <input
                            type="date"
                            name="transaction_date"
                            class="form-control"
                            value="<?php echo date('Y-m-d'); ?>"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Notes (Optional)
                        </label>

                        <textarea
                            name="notes"
                            class="form-control"
                            rows="2"
                            maxlength="5000"
                            placeholder="Add some notes..."></textarea>

                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <button
                            type="button"
                            class="btn btn-light rounded-3"
                            data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button
                            type="submit"
                            class="btn text-white rounded-3 px-4"
                            style="background:#7828e8;"
                            <?php echo empty($wallets) ? 'disabled' : ''; ?>>

                            Save Transaction

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- ========================================
     EDIT AND DELETE MODALS
======================================== -->

<?php foreach ($transactions as $transaction): ?>

    <!-- EDIT MODAL -->

    <div class="modal fade"
         id="editModal<?php echo (int) $transaction['id']; ?>"
         tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 rounded-4 shadow">

                <form method="POST">

                    <div class="modal-header border-0 px-4 pt-4">

                        <h5 class="modal-title fw-bold">
                            Edit Transaction
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body px-4">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?php echo escape($csrfToken); ?>">

                        <input
                            type="hidden"
                            name="action"
                            value="edit">

                        <input
                            type="hidden"
                            name="transaction_id"
                            value="<?php echo (int) $transaction['id']; ?>">

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Transaction Type
                            </label>

                            <select
                                name="transaction_type"
                                class="form-select"
                                required>

                                <option
                                    value="income"
                                    <?php echo $transaction['transaction_type'] === 'income' ? 'selected' : ''; ?>>

                                    Income

                                </option>

                                <option
                                    value="expense"
                                    <?php echo $transaction['transaction_type'] === 'expense' ? 'selected' : ''; ?>>

                                    Expense

                                </option>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Description
                            </label>

                            <input
                                type="text"
                                name="description"
                                class="form-control"
                                maxlength="255"
                                value="<?php echo escape($transaction['description']); ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Amount (Rp)
                            </label>

                            <input
                                type="number"
                                name="amount"
                                class="form-control"
                                min="0.01"
                                max="9999999999999.99"
                                step="0.01"
                                value="<?php echo escape($transaction['amount']); ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Category
                            </label>

                            <select
                                name="category"
                                class="form-select"
                                required>

                                <?php foreach ($categories as $category): ?>

                                    <option
                                        value="<?php echo escape($category); ?>"
                                        <?php echo $transaction['category'] === $category ? 'selected' : ''; ?>>

                                        <?php echo escape($category); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Wallet
                            </label>

                            <select
                                name="wallet_id"
                                class="form-select"
                                required>

                                <?php foreach ($wallets as $wallet): ?>

                                    <option
                                        value="<?php echo (int) $wallet['id']; ?>"
                                        <?php echo (int) $transaction['wallet_id'] === (int) $wallet['id'] ? 'selected' : ''; ?>>

                                        <?php echo escape($wallet['wallet_name']); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Date
                            </label>

                            <input
                                type="date"
                                name="transaction_date"
                                class="form-control"
                                value="<?php echo escape($transaction['transaction_date']); ?>"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label fw-semibold">
                                Notes (Optional)
                            </label>

                            <textarea
                                name="notes"
                                class="form-control"
                                rows="2"
                                maxlength="5000"><?php echo escape($transaction['notes'] ?? ''); ?></textarea>

                        </div>

                    </div>

                    <div class="modal-footer border-0 px-4 pb-4">

                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button
                            type="submit"
                            class="btn text-white"
                            style="background:#7828e8;">

                            Save Changes

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- DELETE MODAL -->

    <div class="modal fade"
         id="deleteModal<?php echo (int) $transaction['id']; ?>"
         tabindex="-1">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 rounded-4 shadow">

                <form method="POST">

                    <div class="modal-header border-0">

                        <h5 class="modal-title fw-bold">
                            Delete Transaction
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?php echo escape($csrfToken); ?>">

                        <input
                            type="hidden"
                            name="action"
                            value="delete">

                        <input
                            type="hidden"
                            name="transaction_id"
                            value="<?php echo (int) $transaction['id']; ?>">

                        <p class="mb-0">

                            Are you sure you want to delete

                            <strong>
                                <?php echo escape($transaction['description']); ?>
                            </strong>?

                        </p>

                        <small class="text-muted">
                            The wallet balance will also be adjusted.
                        </small>

                    </div>

                    <div class="modal-footer border-0">

                        <button
                            type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button
                            type="submit"
                            class="btn btn-danger">

                            Delete Transaction

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/adminlte.js"></script>

</body>
</html>
