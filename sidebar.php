<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$currentPage = basename($currentPath ?: ($_SERVER['PHP_SELF'] ?? ''));
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <a href="dashboard.php" class="brand-link">
      <img
        src="assets/img/spendly-01.png"
        alt="Spendly Logo"
        class="brand-image opacity-75 shadow"
      />
      <span style="color: #6d28d9 !important; font-weight: bold;">SPENDLY</span>
    </a>
  </div>
  <!--end::Sidebar Brand-->

  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Main navigation">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        data-accordion="false"
        id="navigation"
      >
        <li class="nav-header">MAIN MENU</li>
        <li class="nav-item">
          <a href="dashboard.php" class="nav-link <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="transaksi.php" class="nav-link <?= $currentPage === 'transaksi.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-arrow-left-right"></i>
            <p>Transactions</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="mywallets.php" class="nav-link <?= $currentPage === 'mywallets.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-wallet2"></i>
            <p>My Wallet</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="analytics.php" class="nav-link <?= $currentPage === 'laporan.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-bar-chart-line"></i>
            <p>Analytics</p>
          </a>
        </li>

        <li class="nav-header">FEATURES</li>
        <li class="nav-item">
          <a href="target.php" class="nav-link <?= $currentPage === 'target.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-piggy-bank"></i>
            <p>Savings</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="tagihan.php" class="nav-link <?= $currentPage === 'tagihan.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-receipt"></i>
            <p>Bills</p>
          </a>
        </li>

        <li class="nav-header">GENERAL</li>
        <li class="nav-item">
          <a href="pengaturan.php" class="nav-link <?= $currentPage === 'pengaturan.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-gear"></i>
            <p>Settings</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="logout.php" class="nav-link">
            <i class="nav-icon bi bi-box-arrow-right"></i>
            <p>Log out</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>