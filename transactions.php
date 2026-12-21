
<?php
session_start();
require_once 'koneksi.php';

// ========================================
// 1. AUTHENTICATION
// ========================================

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$userId = $_SESSION['user_id'];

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

function rupiah($amount) {
    return 'Rp' . number_format((float)$amount, 0, ',', '.');
}

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirectPage() {
    header("Location: transactions.php");
    exit;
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

function setMessage($message, $type = 'success') {
    $_SESSION['transaction_message'] = $message;
    $_SESSION['transaction_message_type'] = $type;
}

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
// 6. TRANSACTION HANDLER
// ========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($csrfToken, $_POST['csrf_token'])
    ) {
        die('Invalid CSRF token.');
    }

    $action = $_POST['action'] ?? '';

    // ====================================
    // ADD TRANSACTION
    // ====================================

    if ($action === 'add') {

        $type = $_POST['transaction_type'] ?? '';
        $description = trim($_POST['description'] ?? '');
        $category = $_POST['category'] ?? '';
        $walletId = (int)($_POST['wallet_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $date = $_POST['transaction_date'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        if (
            !in_array($type, ['income', 'expense'], true) ||
            $description === '' ||
            !in_array($category, $categories, true) ||
            $walletId <= 0 ||
            $amount <= 0 ||
            $date === ''
        ) {
            setMessage('Please complete all required fields.', 'danger');
            redirectPage();
        }

        try {

            $koneksi->beginTransaction();

            // Lock wallet and verify ownership
            $stmt = $koneksi->prepare("
                SELECT id, balance
                FROM wallets
                WHERE id = :wallet_id
                AND user_id = :user_id
                FOR UPDATE
            ");

            $stmt->execute([
                'wallet_id' => $walletId,
                'user_id' => $userId
            ]);

            $wallet = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$wallet) {
                throw new Exception('Wallet not found.');
            }

            $currentBalance = (float)$wallet['balance'];

            if ($type === 'expense' && $currentBalance < $amount) {
                throw new Exception('Insufficient wallet balance.');
            }

            // Insert transaction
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
                'wallet_id' => $walletId,
                'type' => $type,
                'category' => $category,
                'amount' => $amount,
                'description' => $description,
                'notes' => $notes,
                'transaction_date' => $date
            ]);

            // Update wallet balance
            $balanceChange = $type === 'income'
                ? $amount
                : -$amount;

            $stmt = $koneksi->prepare("
                UPDATE wallets
                SET balance = COALESCE(balance, 0) + :change
                WHERE id = :wallet_id
                AND user_id = :user_id
            ");

            $stmt->execute([
                'change' => $balanceChange,
                'wallet_id' => $walletId,
                'user_id' => $userId
            ]);

            $koneksi->commit();

            setMessage('Transaction added successfully.');

        } catch (Throwable $e) {

            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }

            setMessage($e->getMessage(), 'danger');
        }

        redirectPage();
    }

    // ====================================
    // EDIT TRANSACTION
    // ====================================

    if ($action === 'edit') {

        $transactionId = (int)($_POST['transaction_id'] ?? 0);
        $type = $_POST['transaction_type'] ?? '';
        $description = trim($_POST['description'] ?? '');
        $category = $_POST['category'] ?? '';
        $walletId = (int)($_POST['wallet_id'] ?? 0);
        $amount = (float)($_POST['amount'] ?? 0);
        $date = $_POST['transaction_date'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        if (
            $transactionId <= 0 ||
            !in_array($type, ['income', 'expense'], true) ||
            $description === '' ||
            !in_array($category, $categories, true) ||
            $walletId <= 0 ||
            $amount <= 0 ||
            $date === ''
        ) {
            setMessage('Invalid transaction information.', 'danger');
            redirectPage();
        }

        try {

            $koneksi->beginTransaction();

            // Lock existing transaction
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

            $oldWalletId = (int)$oldTransaction['wallet_id'];

            // Lock affected wallets in consistent order
            $walletIds = array_unique([
                $oldWalletId,
                $walletId
            ]);

            sort($walletIds);

            $walletBalances = [];

            foreach ($walletIds as $id) {

                $stmt = $koneksi->prepare("
                    SELECT id, balance
                    FROM wallets
                    WHERE id = :id
                    AND user_id = :user_id
                    FOR UPDATE
                ");

                $stmt->execute([
                    'id' => $id,
                    'user_id' => $userId
                ]);

                $wallet = $stmt->fetch(PDO::FETCH_ASSOC);

                if (!$wallet) {
                    throw new Exception('Wallet not found.');
                }

                $walletBalances[$id] = (float)$wallet['balance'];
            }

            // Reverse previous transaction effect
            $oldAmount = (float)$oldTransaction['amount'];

            $oldChange = $oldTransaction['transaction_type'] === 'income'
                ? -$oldAmount
                : $oldAmount;

            $walletBalances[$oldWalletId] += $oldChange;

            // Apply new transaction effect
            $newChange = $type === 'income'
                ? $amount
                : -$amount;

            $walletBalances[$walletId] += $newChange;

            if ($walletBalances[$walletId] < 0) {
                throw new Exception('Insufficient wallet balance.');
            }

            // Save wallet balances
            foreach ($walletBalances as $id => $balance) {

                $stmt = $koneksi->prepare("
                    UPDATE wallets
                    SET balance = :balance
                    WHERE id = :id
                    AND user_id = :user_id
                ");

                $stmt->execute([
                    'balance' => $balance,
                    'id' => $id,
                    'user_id' => $userId
                ]);
            }

            // Update transaction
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
                'wallet_id' => $walletId,
                'type' => $type,
                'category' => $category,
                'amount' => $amount,
                'description' => $description,
                'notes' => $notes,
                'transaction_date' => $date,
                'id' => $transactionId,
                'user_id' => $userId
            ]);

            $koneksi->commit();

            setMessage('Transaction updated successfully.');

        } catch (Throwable $e) {

            if ($koneksi->inTransaction()) {
                $koneksi->rollBack();
            }

            setMessage($e->getMessage(), 'danger');
        }

        redirectPage();
    }

    // ====================================
    // DELETE TRANSACTION
    // ====================================

    if ($action === 'delete') {

        $transactionId = (int)($_POST['transaction_id'] ?? 0);

        try {

            $koneksi->beginTransaction();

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

            $walletId = (int)$transaction['wallet_id'];
            $amount = (float)$transaction['amount'];

            $stmt = $koneksi->prepare("
                SELECT balance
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

            // Reverse transaction effect
            $balanceChange = $transaction['transaction_type'] === 'income'
                ? -$amount
                : $amount;

            $newBalance = (float)$wallet['balance'] + $balanceChange;

            if ($newBalance < 0) {
                throw new Exception(
                    'Cannot delete this transaction because the resulting balance would be negative.'
                );
            }

            $stmt = $koneksi->prepare("
                UPDATE wallets
                SET balance = :balance
                WHERE id = :id
                AND user_id = :user_id
            ");

            $stmt->execute([
                'balance' => $newBalance,
                'id' => $walletId,
                'user_id' => $userId
            ]);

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

            setMessage($e->getMessage(), 'danger');
        }

        redirectPage();
    }
}

// ========================================
// 7. GET WALLETS
// ========================================

$stmt = $koneksi->prepare("
    SELECT id, wallet_name, wallet_type, balance
    FROM wallets
    WHERE user_id = :user_id
    ORDER BY id ASC
");

$stmt->execute(['user_id' => $userId]);

$wallets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 8. GET TRANSACTIONS
// ========================================

$stmt = $koneksi->prepare("
    SELECT
        t.*,
        w.wallet_name
    FROM transactions t
    INNER JOIN wallets w ON w.id = t.wallet_id
    WHERE t.user_id = :user_id
    ORDER BY t.transaction_date DESC, t.id DESC
");

$stmt->execute(['user_id' => $userId]);

$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 9. SUMMARY
// ========================================

$stmt = $koneksi->prepare("
    SELECT
        COALESCE(
            SUM(CASE WHEN transaction_type = 'income'
                THEN amount ELSE 0 END), 0
        ) AS total_income,

        COALESCE(
            SUM(CASE WHEN transaction_type = 'expense'
                THEN amount ELSE 0 END), 0
        ) AS total_expense,

        COUNT(*) AS total_transactions

    FROM transactions
    WHERE user_id = :user_id
");

$stmt->execute(['user_id' => $userId]);

$summary = $stmt->fetch(PDO::FETCH_ASSOC);

$totalIncome = (float)$summary['total_income'];
$totalExpense = (float)$summary['total_expense'];
$netBalance = $totalIncome - $totalExpense;
$totalTransactions = (int)$summary['total_transactions'];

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

        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Transactions</h3>
                <p class="text-muted mb-0">
                    Manajemen dan catat income dan expenses.
                </p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <?php if ($message): ?>
                    <div class="alert alert-<?php echo escape($messageType); ?> alert-dismissible fade show">
                        <?php echo escape($message); ?>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="alert"></button>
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
                                    <?php echo rupiah($totalIncome); ?>
                                </h4>
                                <small class="text-muted">Total uang diterima</small>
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
                                    <?php echo rupiah($totalExpense); ?>
                                </h4>
                                <small class="text-muted">Total uang keluar</small>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">Net Balance</span>
                                    <i class="bi bi-wallet-fill fs-4" style="color:#7828e8;"></i>
                                </div>
                                <h4 class="fw-bold mb-1">
                                    <?php echo rupiah($netBalance); ?>
                                </h4>
                                <small class="text-muted">Income dikurangi expenses</small>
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
                                    <?php echo $totalTransactions; ?>
                                </h4>
                                <small class="text-muted">Transaksi yang dicatat</small>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- HISTORY HEADER -->

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

                    <div>
                        <h5 class="fw-bold mb-1">Transaction History</h5>
                        <p class="text-muted mb-0">
                            Lihat dan kelola semua transaksi.
                        </p>
                    </div>

                    <button class="btn text-white rounded-3 px-4"
                            style="background:#7828e8;"
                            data-bs-toggle="modal"
                            data-bs-target="#addTransactionModal">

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
                                                    <?php echo date(
                                                        'd M Y',
                                                        strtotime($transaction['transaction_date'])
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

                                                    <button class="btn btn-sm btn-light text-primary me-1"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editModal<?php echo $transaction['id']; ?>">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>

                                                    <button class="btn btn-sm btn-light text-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteModal<?php echo $transaction['id']; ?>">
                                                        <i class="bi bi-trash"></i>
                                                    </button>

                                                </td>

                                            </tr>

                                            <!-- EDIT MODAL -->

                                            <div class="modal fade"
                                                 id="editModal<?php echo $transaction['id']; ?>"
                                                 tabindex="-1">

                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 rounded-4 shadow">

                                                        <form method="POST">

                                                            <div class="modal-header border-0 px-4 pt-4">
                                                                <h5 class="modal-title fw-bold">
                                                                    Edit Transaction
                                                                </h5>
                                                                <button type="button"
                                                                        class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                            </div>

                                                            <div class="modal-body px-4">

                                                                <input type="hidden" name="csrf_token"
                                                                       value="<?php echo escape($csrfToken); ?>">

                                                                <input type="hidden" name="action"
                                                                       value="edit">

                                                                <input type="hidden" name="transaction_id"
                                                                       value="<?php echo $transaction['id']; ?>">

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">
                                                                        Transaction Type
                                                                    </label>

                                                                    <select name="transaction_type"
                                                                            class="form-select" required>

                                                                        <option value="income"
                                                                            <?php echo $transaction['transaction_type'] === 'income' ? 'selected' : ''; ?>>
                                                                            Income
                                                                        </option>

                                                                        <option value="expense"
                                                                            <?php echo $transaction['transaction_type'] === 'expense' ? 'selected' : ''; ?>>
                                                                            Expense
                                                                        </option>

                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">
                                                                        Description
                                                                    </label>

                                                                    <input type="text"
                                                                           name="description"
                                                                           class="form-control"
                                                                           value="<?php echo escape($transaction['description']); ?>"
                                                                           required>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">
                                                                        Amount (Rp)
                                                                    </label>

                                                                    <input type="number"
                                                                           name="amount"
                                                                           class="form-control"
                                                                           min="1"
                                                                           step="0.01"
                                                                           value="<?php echo escape($transaction['amount']); ?>"
                                                                           required>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">
                                                                        Category
                                                                    </label>

                                                                    <select name="category"
                                                                            class="form-select" required>

                                                                        <?php foreach ($categories as $category): ?>

                                                                            <option value="<?php echo escape($category); ?>"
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

                                                                    <select name="wallet_id"
                                                                            class="form-select" required>

                                                                        <?php foreach ($wallets as $wallet): ?>

                                                                            <option value="<?php echo $wallet['id']; ?>"
                                                                                <?php echo (int)$transaction['wallet_id'] === (int)$wallet['id'] ? 'selected' : ''; ?>>

                                                                                <?php echo escape($wallet['wallet_name']); ?>

                                                                            </option>

                                                                        <?php endforeach; ?>

                                                                    </select>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">
                                                                        Date
                                                                    </label>

                                                                    <input type="date"
                                                                           name="transaction_date"
                                                                           class="form-control"
                                                                           value="<?php echo escape($transaction['transaction_date']); ?>"
                                                                           required>
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label class="form-label fw-semibold">
                                                                        Notes (Optional)
                                                                    </label>

                                                                    <textarea name="notes"
                                                                              class="form-control"
                                                                              rows="2"><?php echo escape($transaction['notes'] ?? ''); ?></textarea>
                                                                </div>

                                                            </div>

                                                            <div class="modal-footer border-0 px-4 pb-4">

                                                                <button type="button"
                                                                        class="btn btn-light"
                                                                        data-bs-dismiss="modal">
                                                                    Cancel
                                                                </button>

                                                                <button type="submit"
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
                                                 id="deleteModal<?php echo $transaction['id']; ?>"
                                                 tabindex="-1">

                                                <div class="modal-dialog modal-dialog-centered">

                                                    <div class="modal-content border-0 rounded-4 shadow">

                                                        <form method="POST">

                                                            <div class="modal-header border-0">
                                                                <h5 class="modal-title fw-bold">
                                                                    Delete Transaction
                                                                </h5>

                                                                <button type="button"
                                                                        class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                            </div>

                                                            <div class="modal-body">

                                                                <input type="hidden" name="csrf_token"
                                                                       value="<?php echo escape($csrfToken); ?>">

                                                                <input type="hidden" name="action"
                                                                       value="delete">

                                                                <input type="hidden" name="transaction_id"
                                                                       value="<?php echo $transaction['id']; ?>">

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

                                                                <button type="button"
                                                                        class="btn btn-light"
                                                                        data-bs-dismiss="modal">
                                                                    Cancel
                                                                </button>

                                                                <button type="submit"
                                                                        class="btn btn-danger">
                                                                    Delete Transaction
                                                                </button>

                                                            </div>

                                                        </form>

                                                    </div>

                                                </div>

                                            </div>

                                        <?php endforeach; ?>

                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <?php include 'footer.php'; ?>

</div>

<!-- ADD TRANSACTION MODAL -->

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
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body px-4 pb-4">

                    <input type="hidden" name="csrf_token"
                           value="<?php echo escape($csrfToken); ?>">

                    <input type="hidden" name="action" value="add">

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Transaction Type
                        </label>

                        <select name="transaction_type"
                                class="form-select" required>

                            <option value="">Choose type</option>
                            <option value="income">Income</option>
                            <option value="expense">Expense</option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Description
                        </label>

                        <input type="text"
                               name="description"
                               class="form-control"
                               placeholder="e.g. Monthly salary"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Amount (Rp)
                        </label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               placeholder="Enter amount"
                               min="1"
                               step="0.01"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Category
                        </label>

                        <select name="category"
                                class="form-select" required>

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
                                class="form-select" required>

                            <option value="">Choose wallet</option>

                            <?php foreach ($wallets as $wallet): ?>

                                <option value="<?php echo $wallet['id']; ?>">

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

                        <input type="date"
                               name="transaction_date"
                               class="form-control"
                               value="<?php echo date('Y-m-d'); ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label fw-semibold">
                            Notes (Optional)
                        </label>

                        <textarea name="notes"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Add some notes..."></textarea>

                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <button type="button"
                                class="btn btn-light rounded-3"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit"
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/adminlte.js"></script>

</body>
</html>
