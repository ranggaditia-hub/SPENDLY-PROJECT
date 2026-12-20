<?php
  session_start();
  if ($_SESSION['nama']!="") {

  }
  else {
    header ("Location: index.php");
  }
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>SPENDLY | Dashboard</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css"
      integrity="sha256-VzMk9RVNVApO0cXfOO7il3dD8OPyu0aDyyLDd8EEGk8="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/jsvectormap.min.css"
      integrity="sha256-Zshqz6X+Rs2Rf5sPtiSba+rwLBL1ZTyLBppbYOstR9M="
      crossorigin="anonymous"
    />
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-light" data-bs-theme="light">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <?php
        include('header.php');
      ?>
      <!--end::Header-->
      <!--begin::Sidebar-->
        <?php
          include('sidebar.php');
        ?>
      <!--end::Sidebar-->
      <!--begin::App Main-->
<main class="app-main">

  <!-- Savings Header -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">
        <div class="col-sm-6">
          <h1 class="mb-1 fs-3 fw-bold">My Savings</h1>
          <p class="text-secondary mb-0">
            Manage your savings and reach your financial goals.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Savings Content -->
  <div class="app-content">
    <div class="container-fluid">

      <!-- Overview Title -->
      <h5 class="fw-bold mb-3">Savings Overview</h5>

      <!-- Summary Cards -->
      <div class="row g-3 mb-4">

        <!-- Total Savings -->
        <div class="col-12">
          <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
              <i class="bi bi-piggy-bank fs-3"
                 style="color:#7828e8;"></i>
              <p class="text-secondary mt-3 mb-1">
                Total Savings
              </p>
              <h3 class="fw-bold mb-2">Rp8.500.000</h3>
              <small class="text-success">
                <i class="bi bi-arrow-up"></i>
                Your accumulated savings
              </small>
            </div>
          </div>
        </div>


<!-- My Saving Goals -->
<div class="d-flex justify-content-between align-items-center mb-3 mt-4">
  <div>
    <h5 class="fw-bold mb-1">My Saving Goals</h5>
    <p class="text-secondary small mb-0">
      Track your progress and achieve your dreams.
    </p>
  </div>

<button class="btn text-white rounded-3 px-3"
        style="background:#7828e8;"
        data-bs-toggle="modal"
        data-bs-target="#addGoalModal">
  <i class="bi bi-plus-lg me-1"></i>
  Add New Goal
</button>

</div>

<div class="row g-3 mb-4">

  <!-- Goal 1 -->
  <div class="col-lg-4 col-md-6 col-12">
    <div class="card border-0 shadow-sm rounded-4 h-100">
      <div class="card-body p-4">

        <div class="d-flex justify-content-between mb-3">
          <div class="rounded-3 p-3"
               style="background:#f3ebff;">
            <i class="bi bi-laptop fs-4"
               style="color:#7828e8;"></i>
          </div>
          <span class="badge rounded-pill align-self-start"
                style="background:#f3ebff;color:#7828e8;">
            In Progress
          </span>
        </div>

        <h6 class="fw-bold">Buy a New Laptop</h6>
        <p class="text-secondary small">Personal Goal</p>

        <div class="d-flex justify-content-between mb-2">
          <small class="fw-semibold">Rp6.000.000</small>
          <small class="text-secondary">Rp10.000.000</small>
        </div>

        <div class="progress rounded-pill mb-3"
             style="height:8px;background:#eee8f8;">
          <div class="progress-bar rounded-pill"
               style="width:60%;background:#7828e8;"></div>
        </div>

        <div class="d-flex justify-content-between">
          <small class="text-success fw-semibold">60% saved</small>
          <small class="text-secondary">Deadline: Mar 2027</small>
        </div>

        <div class="d-flex gap-2 mt-3">

        <button class="btn btn-sm text-white rounded-3 px-3"
                style="background:#7828e8;"
                data-bs-toggle="modal"
                data-bs-target="#addMoneyModal">
            <i class="bi bi-plus-circle me-1"></i>
            Add Money
        </button>

        <button class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                data-bs-toggle="modal"
                data-bs-target="#laptopDetailModal">
            View Details
        </button>

        </div>

      </div>
    </div>
  </div>
    
  <!-- Goal 2 -->
  <div class="col-lg-4 col-md-6 col-12">
    <div class="card border-0 shadow-sm rounded-4 h-100">
      <div class="card-body p-4">

        <div class="d-flex justify-content-between mb-3">
          <div class="rounded-3 p-3"
               style="background:#fff0f5;">
            <i class="bi bi-airplane fs-4 text-danger"></i>
          </div>
          <span class="badge rounded-pill align-self-start"
                style="background:#fff0f5;color:#d65a91;">
            In Progress
          </span>
        </div>

        <h6 class="fw-bold">Holiday Fund</h6>
        <p class="text-secondary small">Travel Goal</p>

        <div class="d-flex justify-content-between mb-2">
          <small class="fw-semibold">Rp3.000.000</small>
          <small class="text-secondary">Rp5.000.000</small>
        </div>

        <div class="progress rounded-pill mb-3"
             style="height:8px;background:#f8eaf0;">
          <div class="progress-bar rounded-pill"
               style="width:60%;background:#e58ab2;"></div>
        </div>

        <div class="d-flex justify-content-between">
          <small class="text-success fw-semibold">60% saved</small>
          <small class="text-secondary">Deadline: Jun 2027</small>
        </div>

        <div class="d-flex gap-2 mt-3">

        <button class="btn btn-sm text-white rounded-3 px-3"
                style="background:#7828e8;"
                data-bs-toggle="modal"
                data-bs-target="#addMoneyModal">
            <i class="bi bi-plus-circle me-1"></i>
            Add Money
        </button>

        <button class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                data-bs-toggle="modal"
                data-bs-target="#holidayDetailModal">
            View Details
        </button>

        </div>

      </div>
    </div>
  </div>

  <!-- Goal 3 -->
  <div class="col-lg-4 col-md-6 col-12">
    <div class="card border-0 shadow-sm rounded-4 h-100">
      <div class="card-body p-4">

        <div class="d-flex justify-content-between mb-3">
          <div class="rounded-3 p-3"
               style="background:#eaf5ff;">
            <i class="bi bi-shield-check fs-4 text-primary"></i>
          </div>
          <span class="badge rounded-pill align-self-start"
                style="background:#eaf5ff;color:#2878c8;">
            In Progress
          </span>
        </div>

        <h6 class="fw-bold">Emergency Fund</h6>
        <p class="text-secondary small">Financial Security</p>

        <div class="d-flex justify-content-between mb-2">
          <small class="fw-semibold">Rp4.000.000</small>
          <small class="text-secondary">Rp10.000.000</small>
        </div>

        <div class="progress rounded-pill mb-3"
             style="height:8px;background:#eaf2fa;">
          <div class="progress-bar rounded-pill bg-primary"
               style="width:40%;"></div>
        </div>

        <div class="d-flex justify-content-between">
          <small class="text-success fw-semibold">40% saved</small>
          <small class="text-secondary">Deadline: Dec 2027</small>
        </div>

        <div class="d-flex gap-2 mt-3">

        <button class="btn btn-sm text-white rounded-3 px-3"
                style="background:#7828e8;"
                data-bs-toggle="modal"
                data-bs-target="#addMoneyModal">
            <i class="bi bi-plus-circle me-1"></i>
            Add Money
        </button>

        <button class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                data-bs-toggle="modal"
                data-bs-target="#emergencyDetailModal">
            View Details
        </button>

        </div>

      </div>
    </div>
  </div>

<!-- Add New Goal Modal -->
<div class="modal fade" id="addGoalModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Create Saving Goal</h5>
        <button type="button" class="btn-close"
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label fw-semibold">Goal Name</label>
          <input type="text" class="form-control"
                 placeholder="Example: Buy a New Laptop">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Target Amount (Rp)</label>
          <input type="number" class="form-control"
                 placeholder="Enter target amount">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Initial Savings (Rp)</label>
          <input type="number" class="form-control"
                 placeholder="Enter initial savings">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Target Date</label>
          <input type="date" class="form-control">
        </div>
      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light"
                data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn text-white"
                style="background:#7828e8;">
          Create Goal
        </button>
      </div>

    </div>
  </div>
</div>
<!-- End Add New Goal Modal -->

<!-- Add Money Modal -->
<div class="modal fade" id="addMoneyModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Add Money to Savings</h5>
        <button type="button" class="btn-close"
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-3">
          <label class="form-label fw-semibold">Select Saving Goal</label>
          <select class="form-select">
            <option value="">Choose your goal</option>
            <option>Buy a New Laptop</option>
            <option>Holiday Fund</option>
            <option>Emergency Fund</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Amount (Rp)</label>
          <input type="number" class="form-control"
                 placeholder="Enter amount">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Date</label>
          <input type="date" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Note (Optional)</label>
          <textarea class="form-control" rows="2"
                    placeholder="Add a note..."></textarea>
        </div>

      </div>

      <div class="modal-footer border-0">
        <button type="button" class="btn btn-light"
                data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn text-white"
                style="background:#7828e8;">
          Add Money
        </button>
      </div>

    </div>
  </div>
</div>
<!-- End Add Money Modal -->

<!-- Laptop Detail Modal -->
<div class="modal fade" id="laptopDetailModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Saving Goal Details</h5>
        <button type="button" class="btn-close"
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body px-4">

        <div class="text-center mb-4">
          <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center"
               style="width:60px;height:60px;background:#f0e8ff;">
            <i class="bi bi-laptop fs-3" style="color:#7828e8;"></i>
          </div>
          <h5 class="fw-bold mt-3 mb-1">Buy a New Laptop</h5>
          <p class="text-secondary small mb-0">Personal Saving Goal</p>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-6">
            <div class="p-3 rounded-3" style="background:#f7f4fc;">
              <small class="text-secondary">Total Saved</small>
              <h6 class="fw-bold mt-1 mb-0">Rp6.000.000</h6>
            </div>
          </div>

          <div class="col-6">
            <div class="p-3 rounded-3" style="background:#f7f4fc;">
              <small class="text-secondary">Target Amount</small>
              <h6 class="fw-bold mt-1 mb-0">Rp10.000.000</h6>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between mb-2">
            <span class="fw-semibold">Saving Progress</span>
            <span class="fw-bold" style="color:#7828e8;">60%</span>
          </div>
          <div class="progress" style="height:10px;">
            <div class="progress-bar"
                 style="width:60%;background:#7828e8;"></div>
          </div>
        </div>

        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-secondary">Remaining Amount</span>
          <strong>Rp4.000.000</strong>
        </div>

        <div class="d-flex justify-content-between py-2">
          <span class="text-secondary">Target Date</span>
          <strong>March 2027</strong>
        </div>

      </div>

      <div class="modal-footer border-0">
        <button class="btn text-white rounded-3 px-4"
                style="background:#7828e8;"
                data-bs-dismiss="modal">
          Close
        </button>
      </div>

    </div>
  </div>
</div>
<!-- End Laptop Detail Modal -->

<!-- Holiday Detail Modal -->
<div class="modal fade" id="holidayDetailModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Saving Goal Details</h5>
        <button type="button" class="btn-close"
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body px-4">

        <div class="text-center mb-4">
          <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center"
               style="width:60px;height:60px;background:#f0e8ff;">
            <i class="bi bi-airplane fs-3" style="color:#7828e8;"></i>
          </div>
          <h5 class="fw-bold mt-3 mb-1">Holiday Fund</h5>
          <p class="text-secondary small mb-0">Personal Saving Goal</p>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-6">
            <div class="p-3 rounded-3" style="background:#f7f4fc;">
              <small class="text-secondary">Total Saved</small>
              <h6 class="fw-bold mt-1 mb-0">Rp3.000.000</h6>
            </div>
          </div>
          <div class="col-6">
            <div class="p-3 rounded-3" style="background:#f7f4fc;">
              <small class="text-secondary">Target Amount</small>
              <h6 class="fw-bold mt-1 mb-0">Rp5.000.000</h6>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between mb-2">
            <span class="fw-semibold">Saving Progress</span>
            <span class="fw-bold" style="color:#7828e8;">60%</span>
          </div>
          <div class="progress" style="height:10px;">
            <div class="progress-bar"
                 style="width:60%;background:#7828e8;"></div>
          </div>
        </div>

        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-secondary">Remaining Amount</span>
          <strong>Rp2.000.000</strong>
        </div>

        <div class="d-flex justify-content-between py-2">
          <span class="text-secondary">Target Date</span>
          <strong>June 2027</strong>
        </div>

      </div>

      <div class="modal-footer border-0">
        <button class="btn text-white rounded-3 px-4"
                style="background:#7828e8;"
                data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<!-- End Holiday Detail Modal -->

<!-- Emergency Detail Modal -->
<div class="modal fade" id="emergencyDetailModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4">

      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Saving Goal Details</h5>
        <button type="button" class="btn-close"
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body px-4">

        <div class="text-center mb-4">
          <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center"
               style="width:60px;height:60px;background:#f0e8ff;">
            <i class="bi bi-shield-check fs-3" style="color:#7828e8;"></i>
          </div>
          <h5 class="fw-bold mt-3 mb-1">Emergency Fund</h5>
          <p class="text-secondary small mb-0">Personal Saving Goal</p>
        </div>

        <div class="row g-3 mb-4">
          <div class="col-6">
            <div class="p-3 rounded-3" style="background:#f7f4fc;">
              <small class="text-secondary">Total Saved</small>
              <h6 class="fw-bold mt-1 mb-0">Rp4.000.000</h6>
            </div>
          </div>

          <div class="col-6">
            <div class="p-3 rounded-3" style="background:#f7f4fc;">
              <small class="text-secondary">Target Amount</small>
              <h6 class="fw-bold mt-1 mb-0">Rp10.000.000</h6>
            </div>
          </div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between mb-2">
            <span class="fw-semibold">Saving Progress</span>
            <span class="fw-bold" style="color:#7828e8;">40%</span>
          </div>

          <div class="progress" style="height:10px;">
            <div class="progress-bar"
                 style="width:40%;background:#7828e8;"></div>
          </div>
        </div>

        <div class="d-flex justify-content-between py-2 border-bottom">
          <span class="text-secondary">Remaining Amount</span>
          <strong>Rp6.000.000</strong>
        </div>

        <div class="d-flex justify-content-between py-2">
          <span class="text-secondary">Target Date</span>
          <strong>December 2027</strong>
        </div>

      </div>

      <div class="modal-footer border-0">
        <button class="btn text-white rounded-3 px-4"
                style="background:#7828e8;"
                data-bs-dismiss="modal">
          Close
        </button>
      </div>

    </div>
  </div>
</div>
<!-- End Emergency Detail Modal -->

  </div>

</main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <?php
        include('footer.php');
      ?>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="./js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
    <!--end::Color Mode Toggle-->

    <!-- OPTIONAL SCRIPTS -->

    <!-- sortablejs -->
    <script
      src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.7/Sortable.min.js"
      crossorigin="anonymous"
    ></script>

    <!-- sortablejs -->
    <script>
      new Sortable(document.querySelector('.connectedSortable'), {
        group: 'shared',
        handle: '.card-header',
      });

      const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
      cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
      });
    </script>

    <!-- Chart.js + AdminLTE chart theme -->
    <!--begin::Third Party Plugin(Chart.js)-->
    <script
      src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"
      integrity="sha256-PyiPTyaILCa1iTH7WGqbTzA3C13jjWncAFsL0FsI4RM="
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(Chart.js)-->
    <!--begin::Chart.js theme preset-->
    <script>
      // Styles every Chart.js chart on the page from AdminLTE's CSS variables —
      // font, text, gridlines, tooltip and legend — and keeps them in step with the
      // colour mode (ColorMode, the OS in auto mode, or your own code) and with
      // `dir="rtl"`. Canvas can't read CSS, so the values are resolved here and
      // re-applied to every chart whenever <html data-bs-theme> or dir changes.
      (() => {
        'use strict';
        const { Chart } = globalThis;
        if (!Chart) {
          return;
        }

        const root = document.documentElement;
        const cssVar = (name, fallback = '') =>
          getComputedStyle(root).getPropertyValue(name).trim() || fallback;

        // "#0d6efd" (or "#06f") + 0.3 -> "rgba(13, 110, 253, 0.3)"; anything else is returned as is.
        const alpha = (color, opacity) => {
          let hex = String(color).trim().replace(/^#/, '');
          if (!/^[\da-f]{3}([\da-f]{3})?$/i.test(hex)) {
            return color;
          }

          if (hex.length === 3) {
            hex = [...hex].map((c) => c + c).join('');
          }

          const [r, g, b] = [0, 2, 4].map((i) => Number.parseInt(hex.slice(i, i + 2), 16));
          return `rgba(${r}, ${g}, ${b}, ${opacity})`;
        };

        // Scriptable backgroundColor for area charts: the line colour fading to transparent.
        const areaFill =
          (color, from = 0.35, to = 0) =>
          (context) => {
            const { ctx, chartArea } = context.chart;
            if (!chartArea) {
              return alpha(color, from);
            }

            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
            gradient.addColorStop(0, alpha(color, from));
            gradient.addColorStop(1, alpha(color, to));
            return gradient;
          };

        // The theme colours currently in Chart.defaults.
        let applied = [];

        const apply = () => {
          const text = cssVar('--bs-secondary-color', '#6c757d');
          const body = cssVar('--bs-body-color', '#212529');
          const surface = cssVar('--bs-body-bg', '#fff');
          const grid = `rgba(${cssVar('--bs-emphasis-color-rgb', '0, 0, 0')}, 0.08)`;
          const rtl = root.getAttribute('dir') === 'rtl';
          const d = Chart.defaults;
          applied = [text, grid];

          d.font.family = cssVar('--bs-body-font-family', d.font.family);
          d.font.size = 12;
          d.color = text;
          d.borderColor = grid;
          d.maintainAspectRatio = false;

          d.scale.grid.color = grid;
          d.scale.border.color = grid;
          d.scale.ticks.padding = 8;
          // Value axes float, category axes keep only their baseline.
          d.set('scales.linear', { border: { display: false } });
          d.set('scales.category', { grid: { display: false } });

          d.elements.line.borderWidth = 2;
          d.elements.point.radius = 0;
          d.elements.point.hoverRadius = 5;
          d.elements.point.hitRadius = 8;
          d.elements.point.hoverBorderWidth = 2;
          d.elements.point.borderColor = surface;
          d.elements.bar.borderRadius = 4;
          d.elements.arc.borderColor = surface;
          d.elements.arc.borderWidth = 2;

          const { legend, tooltip } = d.plugins;
          legend.position = 'bottom';
          legend.rtl = rtl;
          Object.assign(legend.labels, {
            color: body,
            usePointStyle: true,
            pointStyle: 'circle',
            boxWidth: 8,
            boxHeight: 8,
            padding: 16,
          });

          Object.assign(tooltip, {
            rtl,
            backgroundColor: surface,
            borderColor: cssVar('--bs-border-color', '#dee2e6'),
            borderWidth: 1,
            titleColor: cssVar('--bs-emphasis-color', '#000'),
            bodyColor: body,
            titleFont: { weight: '600' },
            padding: 10,
            cornerRadius: 6,
            caretSize: 5,
            boxPadding: 4,
            usePointStyle: true,
          });

          // Line and bar charts share one tooltip per x value, like a dashboard should.
          for (const type of ['line', 'bar']) {
            Chart.overrides[type].interaction = { mode: 'index', intersect: false };
          }
        };

        // Chart.js copies the scale defaults (tick, grid, border and title colours)
        // into each chart's config when the chart is created, so new defaults alone
        // never reach an existing chart's axes. Drop the copies that still hold the
        // previous theme's colours; update() then copies the new ones in. Colours a
        // chart set for itself are left alone.
        const forgetThemeColors = (options, stale) => {
          for (const [key, value] of Object.entries(options)) {
            if (value && typeof value === 'object' && !Array.isArray(value)) {
              forgetThemeColors(value, stale);
            } else if (/color$/i.test(key) && stale.includes(value)) {
              delete options[key];
            }
          }
        };

        const refresh = () => {
          const stale = applied;
          apply();
          for (const chart of Object.values(Chart.instances)) {
            forgetThemeColors(chart.config.options.scales || {}, stale);
            chart.update('none');
          }
        };

        apply();
        new MutationObserver(refresh).observe(root, {
          attributes: true,
          attributeFilter: ['data-bs-theme', 'dir'],
        });
        // The web font may arrive after the first draw; redraw so labels use it.
        document.fonts?.addEventListener('loadingdone', refresh);

        // Helpers for the page's own chart code.
        // eslint-disable-next-line unicorn/no-global-object-property-assignment
        globalThis.lteChartTheme = { cssVar, alpha, areaFill, refresh };
      })();
    </script>
    <!--end::Chart.js theme preset-->

    <!-- Chart.js -->
    <script>
      // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
      // IT'S ALL JUST JUNK FOR DEMO
      // ++++++++++++++++++++++++++++++++++++++++++

      const { areaFill } = globalThis.lteChartTheme;

      new Chart(document.querySelector('#revenue-chart'), {
        type: 'line',
        data: {
          labels: ["Jan '23", "Feb '23", "Mar '23", "Apr '23", "May '23", "Jun '23", "Jul '23"],
          datasets: [
            {
              label: 'Digital Goods',
              data: [28, 48, 40, 19, 86, 27, 90],
              borderColor: '#0d6efd',
              backgroundColor: areaFill('#0d6efd'),
              pointBackgroundColor: '#0d6efd',
              fill: true,
              tension: 0.4,
            },
            {
              label: 'Electronics',
              data: [65, 59, 80, 81, 56, 55, 40],
              borderColor: '#20c997',
              backgroundColor: areaFill('#20c997'),
              pointBackgroundColor: '#20c997',
              fill: true,
              tension: 0.4,
            },
          ],
        },
        options: {
          plugins: {
            legend: {
              display: false,
            },
            tooltip: {
              callbacks: {
                title: ([item]) =>
                  `${new Date(2023, item.dataIndex).toLocaleString('en', { month: 'long' })} 2023`,
              },
            },
          },
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    </script>

    <!-- jsvectormap -->
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/jsvectormap.min.js"
      integrity="sha256-yjoBT8ZtgknE2gcA8yvWExzw8LsIAfj6/r/XAw889Qw="
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/maps/world.js"
      integrity="sha256-3jwsIc9jvdlaTPxHelZqSxiVedrrJhV+jssQEAAiTt0="
      crossorigin="anonymous"
    ></script>

    <!-- jsvectormap -->
    <script>
      // World map by jsVectorMap
      new jsVectorMap({
        selector: '#world-map',
        map: 'world',
      });

      // Sparkline charts
      const sparkline = (selector, data) =>
        new Chart(document.querySelector(selector), {
          type: 'line',
          data: {
            labels: data.map((value, index) => index + 1),
            datasets: [
              {
                data,
                borderColor: '#DCE6EC',
                backgroundColor: 'rgba(220, 230, 236, 0.3)',
                pointBackgroundColor: '#DCE6EC',
                fill: true,
              },
            ],
          },
          options: {
            layout: { padding: { top: 2 } },
            plugins: {
              legend: { display: false },
              tooltip: {
                displayColors: false,
                callbacks: { title: () => '' },
              },
            },
            scales: {
              x: { display: false },
              y: { display: false, min: 0 },
            },
          },
        });

      sparkline('#sparkline-1', [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021]);
      sparkline('#sparkline-2', [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921]);
      sparkline('#sparkline-3', [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21]);
    </script>
    <!--end::Script-->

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
  <!--end::Body-->
</html>
