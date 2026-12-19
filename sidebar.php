<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$currentPage = basename($currentPath ?: ($_SERVER['PHP_SELF'] ?? ''));
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <a href="dashboard.php" class="brand-link">
      <img
        src="assets/img/AdminLTELogo.png"
        alt="Spendly Logo"
        class="brand-image opacity-75 shadow"
      />
      <span class="brand-text fw-bold text-dark">SPENDLY</span>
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
<<<<<<< HEAD
        </li>
        <li class="nav-item">
          <a href="transaksi.php" class="nav-link <?= $currentPage === 'transaksi.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-arrow-left-right"></i>
            <p>Transactions</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="dompetku.php" class="nav-link <?= $currentPage === 'dompetku.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-wallet2"></i>
            <p>My Wallet</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="laporan.php" class="nav-link <?= $currentPage === 'laporan.php' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-bar-chart-line"></i>
            <p>Analytics</p>
          </a>
        </li>
=======
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Search-->
        <!-- <div class="sidebar-search" role="search">
          <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
          <input
            type="search"
            id="sidebar-search-input"
            class="form-control form-control-sm"
            placeholder="Filter menu…"
            autocomplete="off"
            data-lte-toggle="sidebar-search"
            data-lte-target="#navigation"
          />
          <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
            No matching pages.
          </p>
        </div> -->
        <!--end::Sidebar Search-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item menu-open">
                <!-- <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Dashboard
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a> -->
                <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                  <li class="nav-header">MAIN MENU</li>
                  <li class="nav-item">
                    <a href="dashboard.php" class="nav-link active">
                      <i class="nav-icon bi bi-grid"></i>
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
                    <a href="mywallets.php" class="nav-link">
                      <i class="nav-icon bi bi-wallet2"></i>
                      <p>My Wallet</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="laporan.php" class="nav-link">
                      <i class="nav-icon bi bi-bar-chart-line"></i>
                      <p>Analytics</p>
                    </a>
                  </li>
>>>>>>> 9e603723ca9f1a6c2a08c4acded9854e950cd1c8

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