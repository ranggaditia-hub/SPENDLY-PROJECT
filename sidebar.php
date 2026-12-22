
<?php
// ========================================
// 1. DETECT CURRENT PAGE
// ========================================

$currentPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '',
    PHP_URL_PATH
) ?: '';

$currentPage = basename(
    $currentPath ?: ($_SERVER['PHP_SELF'] ?? '')
);

// ========================================
// 2. ACTIVE MENU HELPER
// ========================================

function isActiveMenu($page, $currentPage) {
    return $page === $currentPage ? 'active' : '';
}
?>

<!-- ========================================
     SIDEBAR
========================================= -->

<aside
    class="app-sidebar bg-body-secondary shadow"
    data-bs-theme="dark"
>

    <!-- ================================== -->
    <!-- SIDEBAR BRAND -->
    <!-- ================================== -->

    <div class="sidebar-brand">

        <a href="dashboard.php" class="brand-link">

            <img
                src="assets/img/spendly-01.png"
                alt="Spendly Logo"
                class="brand-image opacity-75"
            >

            <span style="color: #6d28d9 !important; font-weight: bold;">
                SPENDLY
            </span>

        </a>

    </div>

    <!-- ================================== -->
    <!-- SIDEBAR MENU -->
    <!-- ================================== -->

    <div class="sidebar-wrapper">

        <nav class="mt-2" aria-label="Main navigation">

            <ul
                class="nav sidebar-menu flex-column"
                data-lte-toggle="treeview"
                data-accordion="false"
                id="navigation"
            >

                <!-- MAIN MENU -->
                <li class="nav-header">
                    MAIN MENU
                </li>

                <li class="nav-item">

                    <a
                        href="dashboard.php"
                        class="nav-link <?= isActiveMenu('dashboard.php', $currentPage); ?>"
                    >
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        href="transactions.php"
                        class="nav-link <?= isActiveMenu('transactions.php', $currentPage); ?>"
                    >
                        <i class="nav-icon bi bi-arrow-left-right"></i>
                        <p>Transactions</p>
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        href="mywallets.php"
                        class="nav-link <?= isActiveMenu('mywallets.php', $currentPage); ?>"
                    >
                        <i class="nav-icon bi bi-wallet2"></i>
                        <p>My Wallet</p>
                    </a>

                </li>

                <li class="nav-item">

                    <a
                        href="analytic.php"
                        class="nav-link <?= isActiveMenu('analytic.php', $currentPage); ?>"
                    >
                        <i class="nav-icon bi bi-bar-chart-line"></i>
                        <p>Analytics</p>
                    </a>

                </li>

                <!-- FEATURES -->
                <li class="nav-header">
                    FEATURES
                </li>

                <li class="nav-item">

                    <a
                        href="saving.php"
                        class="nav-link <?= isActiveMenu('saving.php', $currentPage); ?>"
                    >
                        <i class="nav-icon bi bi-piggy-bank"></i>
                        <p>Savings</p>
                    </a>

                </li>

                <!-- GENERAL -->
                <li class="nav-header">
                    GENERAL
                </li>

                <li class="nav-item">

                    <a
                        href="logout.php"
                        class="nav-link"
                    >
                        <i class="nav-icon bi bi-box-arrow-right"></i>
                        <p>Log out</p>
                    </a>

                </li>

            </ul>

        </nav>

    </div>

</aside>
