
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

$userId = (int) $_SESSION['user_id'];

// ========================================
// 2. HELPER FUNCTIONS
// ========================================

function rupiah($angka) {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function escape($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// ========================================
// 3. TOTAL BALANCE
// ========================================

$stmt = $koneksi->prepare("
    SELECT COALESCE(SUM(balance), 0)
    FROM wallets
    WHERE user_id = :user_id
");

$stmt->execute([
    'user_id' => $userId
]);

$totalBalance = (float) $stmt->fetchColumn();

// ========================================
// 4. TOTAL INCOME
// ========================================

$stmt = $koneksi->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM transactions
    WHERE user_id = :user_id
    AND transaction_type = 'income'
");

$stmt->execute([
    'user_id' => $userId
]);

$totalIncome = (float) $stmt->fetchColumn();

// ========================================
// 5. TOTAL EXPENSE
// ========================================

$stmt = $koneksi->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM transactions
    WHERE user_id = :user_id
    AND transaction_type = 'expense'
");

$stmt->execute([
    'user_id' => $userId
]);

$totalExpense = (float) $stmt->fetchColumn();

// ========================================
// 6. FETCH WALLETS
// ========================================

$stmt = $koneksi->prepare("
    SELECT
        wallet_name,
        wallet_type,
        balance
    FROM wallets
    WHERE user_id = :user_id
    ORDER BY created_at DESC
    LIMIT 4
");

$stmt->execute([
    'user_id' => $userId
]);

$wallets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 7. RECENT TRANSACTIONS
// ========================================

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
    LEFT JOIN wallets w
        ON t.wallet_id = w.id
    WHERE t.user_id = :user_id
    ORDER BY
        t.transaction_date DESC,
        t.created_at DESC
    LIMIT 5
");

$stmt->execute([
    'user_id' => $userId
]);

$recentTransactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 8. CASH FLOW - LAST 6 MONTHS
// ========================================

// Tentukan awal periode enam bulan
$startDate = (new DateTime('first day of this month'))
    ->modify('-5 months')
    ->format('Y-m-d');

// Query khusus MySQL
$stmt = $koneksi->prepare("
    SELECT
        DATE_FORMAT(transaction_date, '%Y-%m') AS month_key,

        SUM(
            CASE
                WHEN transaction_type = 'income'
                THEN amount
                ELSE 0
            END
        ) AS income,

        SUM(
            CASE
                WHEN transaction_type = 'expense'
                THEN amount
                ELSE 0
            END
        ) AS expense

    FROM transactions

    WHERE user_id = :user_id
    AND transaction_date >= :start_date

    GROUP BY DATE_FORMAT(transaction_date, '%Y-%m')

    ORDER BY month_key ASC
");

$stmt->execute([
    'user_id' => $userId,
    'start_date' => $startDate
]);

$cashFlowRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 9. PREPARE SIX MONTHS DATA
// ========================================

// Siapkan enam bulan termasuk bulan tanpa transaksi
$cashFlow = [];

$currentMonth = new DateTime('first day of this month');
$currentMonth->modify('-5 months');

for ($i = 0; $i < 6; $i++) {

    $monthKey = $currentMonth->format('Y-m');

    $cashFlow[$monthKey] = [
        'label' => $currentMonth->format('M'),
        'income' => 0,
        'expense' => 0
    ];

    $currentMonth->modify('+1 month');
}

// Masukkan hasil query ke data bulanan
foreach ($cashFlowRows as $row) {

    $monthKey = $row['month_key'];

    if (isset($cashFlow[$monthKey])) {

        $cashFlow[$monthKey]['income'] = (float) $row['income'];

        $cashFlow[$monthKey]['expense'] = (float) $row['expense'];
    }
}

// ========================================
// 10. PREPARE CHART DATA
// ========================================

$chartLabels = [];
$chartIncome = [];
$chartExpense = [];

foreach ($cashFlow as $month) {

    $chartLabels[] = $month['label'];

    $chartIncome[] = $month['income'];

    $chartExpense[] = $month['expense'];
}

?>

<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SPENDLY | Dashboard</title>

    <!-- Fonts -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css"
    >

    <!-- OverlayScrollbars -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css"
    >

    <!-- Bootstrap Icons -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    >

    <!-- AdminLTE -->
    <link rel="stylesheet" href="adminlte.css">

    <style>

        .spendly-purple {
            background-color: #7828e8;
            color: white;
        }

        .wallet-item {
            transition: 0.2s;
        }

        .wallet-item:hover {
            transform: translateY(-3px);
        }

        .wallet-name {
            word-break: break-word;
        }

        .transaction-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 18px;
        }

        .income-icon {
            background: #e7f8ef;
            color: #198754;
        }

        .expense-icon {
            background: #fff0f0;
            color: #dc3545;
        }

    </style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-light" data-bs-theme="light">

<div class="app-wrapper">

    <!-- HEADER -->
    <?php include 'header.php'; ?>

    <!-- SIDEBAR -->
    <?php include 'sidebar.php'; ?>

    <!-- MAIN CONTENT -->
    <main class="app-main">

        <!-- PAGE HEADER -->
        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row">

                    <div class="col-sm-6">
                        <h1 class="mb-0 fs-3">Dashboard</h1>
                    </div>

                </div>

            </div>

        </div>

        <!-- PAGE CONTENT -->
        <div class="app-content">

            <div class="container-fluid">

                <!-- ================================== -->
                <!-- SUMMARY CARDS -->
                <!-- ================================== -->

                <div class="row g-3 mb-4">

                    <!-- MY BALANCE -->
                    <div class="col-lg-4 col-md-6 col-12">

                        <div class="card border-0 rounded-4 shadow-sm spendly-purple h-100">

                            <div class="card-body p-4">

                                <p class="mb-2">My Balance</p>

                                <h3 class="fw-bold">
                                    <?= rupiah($totalBalance); ?>
                                </h3>

                                <small>Total saldo seluruh wallet</small>

                            </div>

                        </div>

                    </div>

                    <!-- INCOME -->
                    <div class="col-lg-4 col-md-6 col-12">

                        <div class="card border-0 rounded-4 shadow-sm h-100">

                            <div class="card-body p-4">

                                <p class="text-secondary mb-2">Income</p>

                                <h3 class="fw-bold text-success">
                                    <?= rupiah($totalIncome); ?>
                                </h3>

                                <small class="text-success">
                                    <i class="bi bi-graph-up-arrow me-1"></i>
                                    Total pemasukan
                                </small>

                            </div>

                        </div>

                    </div>

                    <!-- EXPENSE -->
                    <div class="col-lg-4 col-md-6 col-12">

                        <div class="card border-0 rounded-4 shadow-sm h-100">

                            <div class="card-body p-4">

                                <p class="text-secondary mb-2">Expense</p>

                                <h3 class="fw-bold text-danger">
                                    <?= rupiah($totalExpense); ?>
                                </h3>

                                <small class="text-danger">
                                    <i class="bi bi-graph-down-arrow me-1"></i>
                                    Total pengeluaran
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ================================== -->
                <!-- MY WALLET AND CASH FLOW -->
                <!-- ================================== -->

                <div class="row g-3 mb-4">

                    <!-- MY WALLET -->
                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-header bg-white border-0 pt-4 px-4">

                                <div class="d-flex justify-content-between align-items-center">

                                    <h5 class="fw-bold mb-0">
                                        My Wallet
                                    </h5>

                                    <a
                                        href="mywallets.php?add=true"
                                        class="btn btn-sm rounded-3 text-white"
                                        style="background-color: #7828e8;"
                                    >
                                        <i class="bi bi-plus-lg me-1"></i>
                                        Add New
                                    </a>

                                </div>

                            </div>

                            <div class="card-body p-4">

                                <div class="row g-3">

                                    <?php if (count($wallets) > 0): ?>

                                        <?php foreach ($wallets as $wallet): ?>

                                            <div class="col-6">

                                                <div class="p-3 rounded-3 border bg-light wallet-item">

                                                    <div class="d-flex align-items-center gap-2 mb-3">

                                                        <i class="bi bi-wallet2 fs-4 text-primary"></i>

                                                        <strong class="wallet-name">
                                                            <?= escape($wallet['wallet_name']); ?>
                                                        </strong>

                                                    </div>

                                                    <h6 class="fw-bold mb-1">
                                                        <?= rupiah($wallet['balance']); ?>
                                                    </h6>

                                                    <small class="text-secondary">
                                                        <?= escape($wallet['wallet_type']); ?>
                                                    </small>

                                                </div>

                                            </div>

                                        <?php endforeach; ?>

                                    <?php else: ?>

                                        <div class="col-12 text-center py-4">

                                            <i class="bi bi-wallet2 fs-1 text-secondary"></i>

                                            <p class="text-secondary mt-2 mb-0">
                                                You haven't added any wallet yet.
                                            </p>

                                            <a
                                                href="mywallets.php?add=true"
                                                class="btn btn-sm mt-3 text-white rounded-3"
                                                style="background-color: #7828e8;"
                                            >
                                                Create Your First Wallet
                                            </a>

                                        </div>

                                    <?php endif; ?>

                                </div>

                                <div class="text-end mt-3">

                                    <a
                                        href="mywallets.php"
                                        class="text-decoration-none small"
                                    >
                                        View All Wallets
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- CASH FLOW -->
                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-header bg-white border-0 pt-4 px-4">

                                <h5 class="fw-bold mb-1">
                                    Cash Flow
                                </h5>

                                <small class="text-secondary">
                                    Income vs Expense - 6 Bulan Terakhir
                                </small>

                            </div>

                            <div class="card-body px-4 pb-4">

                                <div class="d-flex gap-4 mb-3">

                                    <div>

                                        <span
                                            class="d-inline-block rounded-circle me-1"
                                            style="width: 9px; height: 9px; background: #7828e8;"
                                        ></span>

                                        <small class="text-secondary">
                                            Income
                                        </small>

                                    </div>

                                    <div>

                                        <span
                                            class="d-inline-block rounded-circle me-1"
                                            style="width: 9px; height: 9px; background: #f0a6ca;"
                                        ></span>

                                        <small class="text-secondary">
                                            Expense
                                        </small>

                                    </div>

                                </div>

                                <div style="height: 210px;">
                                    <canvas id="cashFlowChart"></canvas>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- ================================== -->
                <!-- RECENT TRANSACTIONS -->
                <!-- ================================== -->

                <div class="row g-3 mb-4">

                    <div class="col-12">

                        <div class="card border-0 shadow-sm rounded-4">

                            <div class="card-header bg-white border-0 pt-4 px-4">

                                <div class="d-flex justify-content-between align-items-center">

                                    <h5 class="fw-bold mb-0">
                                        Recent Transactions
                                    </h5>

                                    <a
                                        href="transactions.php"
                                        class="text-decoration-none small"
                                    >
                                        View All
                                        <i class="bi bi-arrow-right"></i>
                                    </a>

                                </div>

                            </div>

                            <div class="card-body p-0">

                                <div class="table-responsive">

                                    <table class="table align-middle mb-0">

                                        <thead class="table-light">

                                            <tr>
                                                <th class="ps-4">Transaction</th>
                                                <th>Wallet</th>
                                                <th>Date</th>
                                                <th class="text-end pe-4">Amount</th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            <?php if (count($recentTransactions) > 0): ?>

                                                <?php foreach ($recentTransactions as $transaction): ?>

                                                    <?php
                                                    $isIncome = $transaction['transaction_type'] === 'income';
                                                    ?>

                                                    <tr>

                                                        <td class="ps-4">

                                                            <div class="d-flex align-items-center gap-3">

                                                                <div class="transaction-icon <?= $isIncome ? 'income-icon' : 'expense-icon'; ?>">

                                                                    <i class="bi <?= $isIncome ? 'bi-arrow-down-left' : 'bi-arrow-up-right'; ?>"></i>

                                                                </div>

                                                                <div>

                                                                    <div class="fw-semibold">
                                                                        <?= escape($transaction['category']); ?>
                                                                    </div>

                                                                    <small class="text-secondary">
                                                                        <?= escape($transaction['description']); ?>
                                                                    </small>

                                                                </div>

                                                            </div>

                                                        </td>

                                                        <td>
                                                            <?= escape($transaction['wallet_name'] ?? 'Wallet deleted'); ?>
                                                        </td>

                                                        <td>
                                                            <?= date('d M Y', strtotime($transaction['transaction_date'])); ?>
                                                        </td>

                                                        <td class="text-end pe-4 fw-semibold <?= $isIncome ? 'text-success' : 'text-danger'; ?>">

                                                            <?= $isIncome ? '+' : '-'; ?>

                                                            <?= rupiah($transaction['amount']); ?>

                                                        </td>

                                                    </tr>

                                                <?php endforeach; ?>

                                            <?php else: ?>

                                                <tr>

                                                    <td colspan="4" class="text-center py-5">

                                                        <i class="bi bi-receipt fs-1 text-secondary"></i>

                                                        <p class="text-secondary mt-2 mb-0">
                                                            No transactions yet.
                                                        </p>

                                                        <a
                                                            href="transactions.php"
                                                            class="btn btn-sm text-white mt-3"
                                                            style="background-color: #7828e8;"
                                                        >
                                                            Add Your First Transaction
                                                        </a>

                                                    </td>

                                                </tr>

                                            <?php endif; ?>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <!-- FOOTER -->
    <?php include 'footer.php'; ?>

</div>

<!-- ================================== -->
<!-- SCRIPTS -->
<!-- ================================== -->

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

<script src="./js/adminlte.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"></script>

<!-- ================================== -->
<!-- CASH FLOW CHART -->
<!-- ================================== -->

<script>

const cashFlowCanvas = document.getElementById('cashFlowChart');

const chartLabels = <?= json_encode($chartLabels, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

const chartIncome = <?= json_encode($chartIncome, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

const chartExpense = <?= json_encode($chartExpense, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;

if (cashFlowCanvas) {

    new Chart(cashFlowCanvas, {

        type: 'line',

        data: {

            labels: chartLabels,

            datasets: [

                {
                    label: 'Income',
                    data: chartIncome,

                    borderColor: '#7828e8',
                    backgroundColor: 'rgba(120, 40, 232, 0.10)',

                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,

                    pointRadius: 4,
                    pointBackgroundColor: '#7828e8'
                },

                {
                    label: 'Expense',
                    data: chartExpense,

                    borderColor: '#f0a6ca',
                    backgroundColor: 'rgba(240, 166, 202, 0.10)',

                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,

                    pointRadius: 4,
                    pointBackgroundColor: '#f0a6ca'
                }

            ]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            return context.dataset.label + ': Rp ' +
                                new Intl.NumberFormat('id-ID').format(context.raw);

                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    grid: {
                        color: '#eeeeee'
                    },

                    ticks: {

                        callback: function(value) {

                            if (value >= 1000000) {
                                return 'Rp ' + (value / 1000000).toFixed(1) + ' jt';
                            }

                            if (value >= 1000) {
                                return 'Rp ' + (value / 1000).toFixed(0) + ' rb';
                            }

                            return 'Rp ' + value;

                        }

                    }

                },

                x: {

                    grid: {
                        display: false
                    }

                }

            }

        }

    });

}

</script>

</body>
</html>
