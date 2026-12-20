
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
// 2. FETCH WALLETS
// ========================================

$stmt = $koneksi->prepare("
    SELECT wallet_name, wallet_type, balance
    FROM wallets
    WHERE user_id = :user_id
    ORDER BY created_at DESC
");

$stmt->execute(['user_id' => $userId]);
$wallets = $stmt->fetchAll(PDO::FETCH_ASSOC);

// ========================================
// 3. CALCULATE TOTAL BALANCE
// ========================================

$totalBalance = 0;

foreach ($wallets as $wallet) {
    $totalBalance += (float) $wallet['balance'];
}

// ========================================
// 4. FORMAT RUPIAH
// ========================================

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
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
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-light" data-bs-theme="light">

<div class="app-wrapper">

    <!-- HEADER -->
    <?php include('header.php'); ?>

    <!-- SIDEBAR -->
    <?php include('sidebar.php'); ?>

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
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="card border-0 rounded-4 shadow-sm spendly-purple">
                            <div class="card-body p-4">

                                <p class="mb-2">My Balance</p>

                                <h2 class="fw-bold">
                                    <?= rupiah($totalBalance); ?>
                                </h2>

                                <small>Total saldo seluruh wallet</small>

                            </div>
                        </div>
                    </div>

                    <!-- INCOME -->
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="card border-0 rounded-4 shadow-sm">
                            <div class="card-body p-4">

                                <p class="text-secondary mb-2">Income</p>

                                <h2 class="fw-bold">Rp 0</h2>

                                <small class="text-success">
                                    <i class="bi bi-graph-up-arrow me-1"></i>
                                    Total pemasukan
                                </small>

                            </div>
                        </div>
                    </div>

                    <!-- EXPENSE -->
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="card border-0 rounded-4 shadow-sm">
                            <div class="card-body p-4">

                                <p class="text-secondary mb-2">Expense</p>

                                <h2 class="fw-bold">Rp 0</h2>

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
                                                            <?= htmlspecialchars($wallet['wallet_name'], ENT_QUOTES, 'UTF-8'); ?>
                                                        </strong>

                                                    </div>

                                                    <h6 class="fw-bold mb-1">
                                                        <?= rupiah($wallet['balance']); ?>
                                                    </h6>

                                                    <small class="text-secondary">
                                                        <?= htmlspecialchars($wallet['wallet_type'], ENT_QUOTES, 'UTF-8'); ?>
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

                            </div>

                        </div>

                    </div>

                    <!-- CASH FLOW -->
                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-header bg-white border-0 pt-4 px-4">

                                <div class="d-flex justify-content-between align-items-center">

                                    <h5 class="fw-bold mb-0">
                                        Cash Flow
                                    </h5>

                                    <select class="form-select form-select-sm rounded-3"
                                            style="width: 110px;">
                                        <option>Monthly</option>
                                        <option>Yearly</option>
                                    </select>

                                </div>

                                <small class="text-secondary">
                                    Income vs Expense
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
                                            style="width: 9px; height: 9px; background: #c9b3f5;"
                                        ></span>

                                        <small class="text-secondary">
                                            Expense
                                        </small>
                                    </div>

                                </div>

                                <div style="height: 210px;">
                                    <canvas id="cashFlowChart"></canvas>
                                </div>

                                <small class="text-secondary d-block mt-2">
                                    Sample data — transaction integration coming soon.
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>

    </main>

    <!-- FOOTER -->
    <?php include('footer.php'); ?>

</div>

<!-- ================================== -->
<!-- SCRIPTS -->
<!-- ================================== -->

<script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>

<script src="./js/adminlte.js"></script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"></script>

<!-- CASH FLOW CHART: TEMPORARY SAMPLE DATA -->
<script>
const cashFlowCanvas = document.getElementById('cashFlowChart');

new Chart(cashFlowCanvas, {
    type: 'line',

    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [
            {
                label: 'Income',
                data: [8, 10, 9, 12, 11, 14],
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
                data: [5, 6, 4, 7, 6, 8],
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
                        return 'Rp ' + value + ' jt';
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
</script>
</body>
</html>
