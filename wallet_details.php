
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
// 2. HELPER FUNCTION
// ========================================

function rupiah($amount) {
    return 'Rp ' . number_format((float) $amount, 0, ',', '.');
}

// ========================================
// 3. GET WALLET ID
// ========================================

$walletId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$walletId || $walletId < 1) {
    header("Location: mywallets.php");
    exit;
}

// ========================================
// 4. GET WALLET DATA
// ========================================

$stmt = $koneksi->prepare("
    SELECT id, wallet_name, wallet_type, balance, created_at
    FROM wallets
    WHERE id = :id
    AND user_id = :user_id
    LIMIT 1
");

$stmt->execute([
    ':id' => $walletId,
    ':user_id' => $userId
]);

$wallet = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$wallet) {
    header("Location: mywallets.php");
    exit;
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Spendly | Wallet Details</title>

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

                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <h1 class="fs-3 fw-bold mb-1">
                            Wallet Details
                        </h1>

                        <p class="text-secondary mb-0">
                            View your wallet information
                        </p>
                    </div>

                    <a href="mywallets.php"
                       class="btn text-white"
                       style="background-color: #6f42c1;">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Wallets

                    </a>

                </div>

            </div>

        </div>

        <div class="app-content">

            <div class="container-fluid">

                <!-- WALLET INFORMATION -->

                <div class="row g-3 mb-4">

                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-body p-4">

                                <div class="d-flex align-items-center gap-3 mb-4">

                                    <div class="rounded-3 p-3"
                                         style="background: #f0eaff;">

                                        <i class="bi bi-wallet2 fs-3"
                                           style="color: #7828e8;"></i>

                                    </div>

                                    <div>

                                        <h4 class="fw-bold mb-1">
                                            <?= htmlspecialchars(
                                                $wallet['wallet_name'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </h4>

                                        <span class="text-secondary">
                                            <?= htmlspecialchars(
                                                $wallet['wallet_type'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>

                                    </div>

                                </div>

                                <p class="text-secondary mb-2">
                                    Current Balance
                                </p>

                                <h2 class="fw-bold mb-0"
                                    style="color: #7828e8;">

                                    <?= rupiah($wallet['balance']) ?>

                                </h2>

                            </div>

                        </div>

                    </div>

                    <div class="col-lg-6">

                        <div class="card border-0 shadow-sm rounded-4 h-100">

                            <div class="card-body p-4">

                                <h6 class="fw-bold mb-3">
                                    Wallet Information
                                </h6>

                                <div class="mb-3">

                                    <small class="text-secondary">
                                        Wallet ID
                                    </small>

                                    <p class="fw-semibold mb-0">
                                        #<?= (int) $wallet['id'] ?>
                                    </p>

                                </div>

                                <div>

                                    <small class="text-secondary">
                                        Created At
                                    </small>

                                    <p class="fw-semibold mb-0">

                                        <?= date(
                                            'd F Y',
                                            strtotime($wallet['created_at'])
                                        ) ?>

                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- TRANSACTION HISTORY -->

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-header bg-white border-0 px-4 pt-4">

                        <h5 class="fw-bold mb-1">
                            Transaction History
                        </h5>

                        <p class="text-secondary small mb-0">
                            All transactions from this wallet
                        </p>

                    </div>

                    <div class="card-body px-4">

                        <div class="text-center py-5">

                            <i class="bi bi-clock-history text-secondary"
                               style="font-size: 45px;"></i>

                            <h6 class="fw-bold mt-3">
                                No Transactions Yet
                            </h6>

                            <p class="text-secondary small mb-0">
                                Your wallet transactions will appear here.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </main>

    <?php include 'footer.php'; ?>

</div>

</body>
</html>
