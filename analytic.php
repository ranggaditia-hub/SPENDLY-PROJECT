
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

// ========================================
// 2. HELPER
// ========================================

function rupiah($amount) {
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// ========================================
// 3. MONTH FILTER
// ========================================

$selectedMonth = $_GET['month'] ?? date('Y-m');

if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $selectedMonth)) {
    $selectedMonth = date('Y-m');
}

$startDate = $selectedMonth . '-01';

$endDate = date(
    'Y-m-d',
    strtotime($startDate . ' +1 month')
);

$selectedMonthLabel = date(
    'F Y',
    strtotime($startDate)
);

// ========================================
// 4. SUMMARY DATA
// ========================================

$stmt = $koneksi->prepare("
    SELECT
        COALESCE(SUM(
            CASE
                WHEN transaction_type = 'income'
                THEN amount ELSE 0
            END
        ), 0) AS total_income,

        COALESCE(SUM(
            CASE
                WHEN transaction_type = 'expense'
                THEN amount ELSE 0
            END
        ), 0) AS total_expense,

        COUNT(*) AS total_transactions

    FROM transactions

    WHERE user_id = ?
    AND transaction_date >= ?
    AND transaction_date < ?
");

$stmt->execute([
    $userId,
    $startDate,
    $endDate
]);

$summary = $stmt->fetch(PDO::FETCH_ASSOC);

$totalIncome = (float) ($summary['total_income'] ?? 0);
$totalExpense = (float) ($summary['total_expense'] ?? 0);
$totalTransactions = (int) ($summary['total_transactions'] ?? 0);

$netBalance = $totalIncome - $totalExpense;

// ========================================
// 5. TOTAL SAVINGS
// ========================================

$stmt = $koneksi->prepare("
    SELECT COALESCE(SUM(current_amount), 0)
    FROM savings
    WHERE user_id = ?
");

$stmt->execute([$userId]);

$totalSavings = (float) $stmt->fetchColumn();

// ========================================
// 6. MONTHLY COMPARISON - LAST 6 MONTHS
// ========================================

$comparisonStartDate = date(
    'Y-m-01',
    strtotime($startDate . ' -5 months')
);

$stmt = $koneksi->prepare("
    SELECT
        DATE_FORMAT(transaction_date, '%Y-%m') AS month_key,

        COALESCE(SUM(
            CASE
                WHEN transaction_type = 'income'
                THEN amount ELSE 0
            END
        ), 0) AS income,

        COALESCE(SUM(
            CASE
                WHEN transaction_type = 'expense'
                THEN amount ELSE 0
            END
        ), 0) AS expense

    FROM transactions

    WHERE user_id = ?
    AND transaction_date >= ?
    AND transaction_date < ?

    GROUP BY DATE_FORMAT(transaction_date, '%Y-%m')
    ORDER BY month_key ASC
");

$stmt->execute([
    $userId,
    $comparisonStartDate,
    $endDate
]);

$monthlyRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$monthlyMap = [];

foreach ($monthlyRows as $row) {
    $monthlyMap[$row['month_key']] = [
        'income' => (float) $row['income'],
        'expense' => (float) $row['expense']
    ];
}

$chartLabels = [];
$incomeChart = [];
$expenseChart = [];

for ($i = 5; $i >= 0; $i--) {

    $month = date(
        'Y-m',
        strtotime($startDate . " -$i months")
    );

    $chartLabels[] = date(
        'M Y',
        strtotime($month . '-01')
    );

    $incomeChart[] = $monthlyMap[$month]['income'] ?? 0;
    $expenseChart[] = $monthlyMap[$month]['expense'] ?? 0;
}

// ========================================
// 7. EXPENSE BY CATEGORY
// ========================================

$stmt = $koneksi->prepare("
    SELECT
        category,
        COALESCE(SUM(amount), 0) AS total

    FROM transactions

    WHERE user_id = ?
    AND transaction_type = 'expense'
    AND transaction_date >= ?
    AND transaction_date < ?

    GROUP BY category
    ORDER BY total DESC
");

$stmt->execute([
    $userId,
    $startDate,
    $endDate
]);

$categoryData = $stmt->fetchAll(PDO::FETCH_ASSOC);

$categoryLabels = [];
$categoryAmounts = [];

foreach ($categoryData as $row) {
    $categoryLabels[] = $row['category'];
    $categoryAmounts[] = (float) $row['total'];
}

// ========================================
// 8. TOP 5 SPENDING CATEGORIES
// ========================================

$topCategories = array_slice($categoryData, 0, 5);

// ========================================
// 9. FINANCIAL INSIGHT
// ========================================

if ($totalIncome <= 0 && $totalExpense <= 0) {

    $savingTitle = 'No Activity Yet';

    $savingInsight = 'Belum ada transaksi pada periode ini. Tambahkan transaksi untuk melihat analisis keuanganmu.';

} elseif ($netBalance > 0) {

    $savingTitle = 'Positive Cash Flow';

    $savingInsight = 'Pemasukanmu lebih besar daripada pengeluaran pada periode ini. Pertahankan pengelolaan keuangan yang baik.';

} elseif ($netBalance < 0) {

    $savingTitle = 'Negative Cash Flow';

    $savingInsight = 'Pengeluaranmu lebih besar daripada pemasukan. Coba evaluasi kategori pengeluaran agar lebih terkendali.';

} else {

    $savingTitle = 'Balanced Cash Flow';

    $savingInsight = 'Pemasukan dan pengeluaranmu seimbang pada periode ini.';

}

if ($totalExpense > $totalIncome && $totalIncome > 0) {

    $spendingInsight = 'Pengeluaran telah melebihi pemasukan. Periksa kembali transaksi dan prioritas kebutuhanmu.';

} elseif ($totalExpense > 0) {

    $spendingInsight = 'Pantau kategori pengeluaran terbesar agar pengelolaan uang tetap sesuai kebutuhan.';

} else {

    $spendingInsight = 'Belum ada pengeluaran tercatat pada periode ini.';

}

// ========================================
// 10. MONTH OPTIONS
// ========================================

$monthOptions = [];

for ($i = 0; $i < 12; $i++) {

    $monthValue = date(
        'Y-m',
        strtotime("-$i months")
    );

    $monthOptions[] = [
        'value' => $monthValue,
        'label' => date(
            'F Y',
            strtotime($monthValue . '-01')
        )
    ];
}

// ========================================
// 11. CHART COLORS
// ========================================

$chartColors = [
    '#7828e8',
    '#a477ed',
    '#d1b8f5',
    '#edb6d1',
    '#f3d5e4',
    '#c8c4d2',
    '#8d79b8'
];

?>

<!doctype html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SPENDLY | Analytics</title>

    <link rel="stylesheet" href="adminlte.css">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    >

    <style>

        .analytics-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            height: 100%;
        }

        .analytics-card .card-body {
            padding: 24px;
        }

        .analytics-icon {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            font-size: 21px;
        }

        .purple-bg {
            background: #f2eaff;
            color: #7828e8;
        }

        .green-bg {
            background: #e8f8ef;
            color: #198754;
        }

        .red-bg {
            background: #fff0f0;
            color: #dc3545;
        }

        .blue-bg {
            background: #eaf2ff;
            color: #0d6efd;
        }

        .analytics-value {
            font-size: 21px;
            font-weight: 700;
            word-break: break-word;
        }

        .analytics-subtitle {
            color: #888;
            font-size: 13px;
        }

        .chart-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        .insight-box {
            padding: 18px;
            border-radius: 14px;
            margin-bottom: 15px;
        }

        .insight-purple {
            background: #f4edff;
        }

        .insight-red {
            background: #fff1f4;
        }

        .category-progress {
            height: 9px;
            background: #f0eafa;
            border-radius: 20px;
        }

        .category-progress .progress-bar {
            background: #7828e8;
            border-radius: 20px;
        }

    </style>

</head>

<body class="layout-fixed sidebar-expand-lg bg-light" data-bs-theme="light">

<div class="app-wrapper">

    <?php include('header.php'); ?>

    <?php include('sidebar.php'); ?>

    <main class="app-main">

        <!-- PAGE HEADER -->

        <div class="app-content-header">

            <div class="container-fluid">

                <div class="row align-items-center">

                    <div class="col-md-6">

                        <h1 class="fs-3 fw-bold mb-1">
                            Analytics
                        </h1>

                        <p class="text-secondary mb-0">
                            Analisis kondisi dan aktivitas keuanganmu.
                        </p>

                    </div>

                    <div class="col-md-6 text-md-end mt-3 mt-md-0">

                        <form method="GET">

                            <select
                                name="month"
                                class="form-select d-inline-block rounded-3"
                                style="width:170px;"
                                onchange="this.form.submit()"
                            >

                                <?php foreach ($monthOptions as $option): ?>

                                    <option
                                        value="<?= e($option['value']) ?>"
                                        <?= $selectedMonth === $option['value'] ? 'selected' : '' ?>
                                    >
                                        <?= e($option['label']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        <!-- PAGE CONTENT -->

        <div class="app-content">

            <div class="container-fluid">

                <!-- SUMMARY -->

                <h5 class="fw-bold mb-3">
                    Period Summary
                </h5>

                <div class="row g-3 mb-4">

                    <!-- INCOME -->

                    <div class="col-lg-3 col-md-6">

                        <div class="card analytics-card">

                            <div class="card-body">

                                <div class="analytics-icon green-bg">
                                    <i class="bi bi-graph-up-arrow"></i>
                                </div>

                                <p class="text-secondary mt-3 mb-1">
                                    Total Pemasukan
                                </p>

                                <h4 class="analytics-value mb-1">
                                    <?= rupiah($totalIncome) ?>
                                </h4>

                                <small class="analytics-subtitle">
                                    <?= $totalTransactions ?> transaksi tercatat
                                </small>

                            </div>

                        </div>

                    </div>

                    <!-- EXPENSE -->

                    <div class="col-lg-3 col-md-6">

                        <div class="card analytics-card">

                            <div class="card-body">

                                <div class="analytics-icon red-bg">
                                    <i class="bi bi-graph-down-arrow"></i>
                                </div>

                                <p class="text-secondary mt-3 mb-1">
                                    Total Pengeluaran
                                </p>

                                <h4 class="analytics-value mb-1">
                                    <?= rupiah($totalExpense) ?>
                                </h4>

                                <small class="analytics-subtitle">
                                    Pengeluaran periode ini
                                </small>

                            </div>

                        </div>

                    </div>

                    <!-- NET BALANCE -->

                    <div class="col-lg-3 col-md-6">

                        <div class="card analytics-card">

                            <div class="card-body">

                                <div class="analytics-icon blue-bg">
                                    <i class="bi bi-wallet2"></i>
                                </div>

                                <p class="text-secondary mt-3 mb-1">
                                    Sisa Uang
                                </p>

                                <h4 class="analytics-value mb-1">
                                    <?= rupiah($netBalance) ?>
                                </h4>

                                <small class="analytics-subtitle">
                                    Pemasukan - Pengeluaran
                                </small>

                            </div>

                        </div>

                    </div>

                    <!-- SAVINGS -->

                    <div class="col-lg-3 col-md-6">

                        <div class="card analytics-card">

                            <div class="card-body">

                                <div class="analytics-icon purple-bg">
                                    <i class="bi bi-piggy-bank"></i>
                                </div>

                                <p class="text-secondary mt-3 mb-1">
                                    Total Tabungan
                                </p>

                                <h4 class="analytics-value mb-1">
                                    <?= rupiah($totalSavings) ?>
                                </h4>

                                <small class="analytics-subtitle">
                                    Akumulasi saving goals
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- FINANCIAL COMPARISON -->

                <div class="card chart-card mb-4">

                    <div class="card-header bg-white border-0 px-4 pt-4">

                        <h5 class="fw-bold mb-1">
                            Financial Comparison
                        </h5>

                        <p class="text-secondary small mb-0">
                            Pemasukan dan pengeluaran selama enam bulan
                        </p>

                    </div>

                    <div class="card-body px-4">

                        <div class="chart-container">
                            <canvas id="comparisonChart"></canvas>
                        </div>

                    </div>

                </div>

                <!-- CATEGORY AND INSIGHT -->

                <div class="row g-3 mb-4">

                    <!-- EXPENSE CATEGORY -->

                    <div class="col-lg-6">

                        <div class="card chart-card h-100">

                            <div class="card-header bg-white border-0 px-4 pt-4">

                                <h5 class="fw-bold mb-1">
                                    Expenses by Category
                                </h5>

                                <p class="text-secondary small mb-0">
                                    Distribusi pengeluaran <?= e($selectedMonthLabel) ?>
                                </p>

                            </div>

                            <div class="card-body px-4">

                                <?php if (empty($categoryData)): ?>

                                    <div class="text-center py-5">

                                        <i class="bi bi-pie-chart fs-1 text-secondary"></i>

                                        <p class="text-secondary mt-3 mb-0">
                                            Belum ada data pengeluaran.
                                        </p>

                                    </div>

                                <?php else: ?>

                                    <div class="chart-container">
                                        <canvas id="expenseCategoryChart"></canvas>
                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                    <!-- FINANCIAL INSIGHT -->

                    <div class="col-lg-6">

                        <div class="card chart-card h-100">

                            <div class="card-header bg-white border-0 px-4 pt-4">

                                <h5 class="fw-bold mb-1">
                                    Financial Insight
                                </h5>

                                <p class="text-secondary small mb-0">
                                    Ringkasan kondisi keuanganmu
                                </p>

                            </div>

                            <div class="card-body p-4">

                                <div class="insight-box insight-purple">

                                    <i
                                        class="bi bi-lightbulb fs-4"
                                        style="color:#7828e8;"
                                    ></i>

                                    <h6 class="fw-bold mt-2">
                                        <?= e($savingTitle) ?>
                                    </h6>

                                    <p class="text-secondary small mb-0">
                                        <?= e($savingInsight) ?>
                                    </p>

                                </div>

                                <div class="insight-box insight-red">

                                    <i class="bi bi-exclamation-circle fs-4 text-danger"></i>

                                    <h6 class="fw-bold mt-2">
                                        Spending Reminder
                                    </h6>

                                    <p class="text-secondary small mb-0">
                                        <?= e($spendingInsight) ?>
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- TOP SPENDING CATEGORIES -->

                <div class="card chart-card mb-4">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

                            <div>

                                <h5 class="fw-bold mb-1">
                                    Top Spending Categories
                                </h5>

                                <p class="text-secondary small mb-0">
                                    Kategori pengeluaran terbesar periode ini
                                </p>

                            </div>

                            <span
                                class="badge rounded-pill px-3 py-2"
                                style="background:#f0e8ff;color:#7828e8;"
                            >
                                <?= e($selectedMonthLabel) ?>
                            </span>

                        </div>

                        <?php if (empty($topCategories)): ?>

                            <div class="text-center py-4">

                                <i class="bi bi-bar-chart fs-1 text-secondary"></i>

                                <p class="text-secondary mt-3 mb-0">
                                    Belum ada pengeluaran pada periode ini.
                                </p>

                            </div>

                        <?php else: ?>

                            <?php foreach ($topCategories as $category): ?>

                                <?php

                                $amount = (float) $category['total'];

                                $percentage = $totalExpense > 0
                                    ? ($amount / $totalExpense) * 100
                                    : 0;

                                ?>

                                <div class="mb-4">

                                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">

                                        <span class="fw-semibold">
                                            <?= e($category['category']) ?>
                                        </span>

                                        <div class="text-end">

                                            <span class="fw-bold">
                                                <?= rupiah($amount) ?>
                                            </span>

                                            <small class="text-secondary ms-2">
                                                <?= number_format($percentage, 1) ?>%
                                            </small>

                                        </div>

                                    </div>

                                    <div class="progress category-progress">

                                        <div
                                            class="progress-bar"
                                            role="progressbar"
                                            style="width:<?= min(100, $percentage) ?>%;"
                                        ></div>

                                    </div>

                                </div>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <?php include('footer.php'); ?>

</div>

<!-- JAVASCRIPT -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

<script src="./js/adminlte.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"></script>

<script>

// ========================================
// 1. DATA FROM PHP
// ========================================

const chartLabels = <?= json_encode($chartLabels) ?>;
const incomeData = <?= json_encode($incomeChart) ?>;
const expenseData = <?= json_encode($expenseChart) ?>;

const categoryLabels = <?= json_encode($categoryLabels) ?>;
const categoryAmounts = <?= json_encode($categoryAmounts) ?>;

const chartColors = <?= json_encode($chartColors) ?>;

// ========================================
// 2. COMPARISON CHART
// ========================================

const comparisonCanvas = document.getElementById('comparisonChart');

if (comparisonCanvas) {

    new Chart(comparisonCanvas, {

        type: 'bar',

        data: {

            labels: chartLabels,

            datasets: [

                {
                    label: 'Pemasukan',
                    data: incomeData,
                    backgroundColor: '#7828e8',
                    borderRadius: 6,
                    barThickness: 18
                },

                {
                    label: 'Pengeluaran',
                    data: expenseData,
                    backgroundColor: '#e8c9dc',
                    borderRadius: 6,
                    barThickness: 18
                }

            ]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: true,
                    position: 'top',
                    align: 'end',

                    labels: {
                        usePointStyle: true,
                        boxWidth: 8,
                        padding: 20
                    }
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            return context.dataset.label + ': Rp ' +
                                context.parsed.y.toLocaleString('id-ID');

                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        callback: function(value) {

                            return 'Rp ' + value.toLocaleString('id-ID');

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

// ========================================
// 3. EXPENSE CATEGORY CHART
// ========================================

const categoryCanvas = document.getElementById('expenseCategoryChart');

if (categoryCanvas && categoryLabels.length > 0) {

    const categoryBackgroundColors = categoryLabels.map(
        function(label, index) {
            return chartColors[index % chartColors.length];
        }
    );

    new Chart(categoryCanvas, {

        type: 'doughnut',

        data: {

            labels: categoryLabels,

            datasets: [{

                data: categoryAmounts,

                backgroundColor: categoryBackgroundColors,

                borderWidth: 2,

                hoverOffset: 8

            }]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',

            plugins: {

                legend: {

                    position: 'bottom',

                    labels: {

                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 18,
                        boxWidth: 8

                    }

                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            return context.label + ': Rp ' +
                                context.parsed.toLocaleString('id-ID');

                        }

                    }

                }

            }

        }

    });

}

</script>

</body>
</html>
