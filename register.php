<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE 4 | Register Page</title>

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
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE 4 | Register Page" />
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
    <link rel="preload" href="adminlte.css" as="style" />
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
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  
  <body class="register-page">
    <main class="register-box">
      <div class="register-card">
        <!-- BRANDING -->
        <section class="register-brand">
          <img src="assets/img/Spendlyputih-01.png" alt="Spendly Logo">
          <h2>Join Spendly.</h2>
          <p>
            Start your financial journey with us.
            Organize your money, manage your
            expenses, and build better habits.
          </p>
        </section>
        <!-- REGISTER FORM -->
        <section class="register-form">
          <h1>Create Account</h1>
          <p class="register-subtitle">
            Fill in your information to get started.
          </p>
          <form action="action_register.php" method="post">
            <div class="register-grid">
              <!-- NAMA -->
              <div class="register-field">
                <label class="form-label" for="registerNama">
                  Full Name
                </label>
                <div class="input-group">
                  <input
                    id="registerNama"
                    name="registerNama"
                    type="text"
                    class="form-control"
                    placeholder="Your full name"
                    required
                  >
                  <span class="input-group-text">
                    <i class="bi bi-person"></i>
                  </span>
                </div>
              </div>
              <!-- EMAIL -->
              <div class="register-field">
                <label class="form-label" for="registerEmail">
                  Email Address
                </label>
                <div class="input-group">
                  <input
                    id="registerEmail"
                    name="registerEmail"
                    type="email"
                    class="form-control"
                    placeholder="Your email"
                    required
                  >
                  <span class="input-group-text">
                    <i class="bi bi-envelope"></i>
                  </span>
                </div>
              </div>
              <!-- PASSWORD -->
              <div class="register-field">
                <label class="form-label" for="registerPassword">
                  Password
                </label>
                <div class="input-group">
                  <input
                    id="registerPassword"
                    name="registerPassword"
                    type="password"
                    class="form-control"
                    placeholder="Create password"
                    required
                  >
                  <span class="input-group-text">
                    <i class="bi bi-lock"></i>
                  </span>
                </div>
              </div>
              <!-- TANGGAL LAHIR -->
              <div class="register-field">
                <label class="form-label" for="registerDate">
                  Date of Birth
                </label>
                <div class="input-group">
                  <input
                    id="registerDate"
                    name="registerDate"
                    type="date"
                    class="form-control"
                    onclick="this.showPicker()"
                  >
                  <span class="input-group-text">
                    <i class="bi bi-calendar"></i>
                  </span>
                </div>
              </div>
              <!-- TELEPON -->
              <div class="register-field">
                <label class="form-label" for="registerTelp">
                  Phone Number
                </label>
                <div class="input-group">
                  <input
                    id="registerTelp"
                    name="registerTelp"
                    type="tel"
                    class="form-control"
                    placeholder="08xxxxxxxxxx"
                  >
                  <span class="input-group-text">
                    <i class="bi bi-telephone"></i>
                  </span>
                </div>
              </div>
              <!-- ALAMAT -->
              <div class="register-field">
                <label class="form-label" for="registerAlamat">
                  Address
                </label>
                <div class="input-group">
                  <input
                    id="registerAlamat"
                    name="registerAlamat"
                    type="text"
                    class="form-control"
                    placeholder="Your address"
                  >
                  <span class="input-group-text">
                    <i class="bi bi-geo-alt"></i>
                  </span>
                </div>
              </div>
            </div>
            <button
              type="submit"
              class="btn btn-spendly w-100 mt-2"
            >
              Create Account
              <i class="bi bi-arrow-right ms-2"></i>
            </button>
          </form>
          <p class="text-center mt-4 mb-0">
            Already have an account?
            <a href="index.php">Sign In</a>
          </p>
        </section>
      </div>
    </main>

    <!-- /.register-box -->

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
    <script src="../js/adminlte.js"></script>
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

    <!--end::Script-->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (isset($_SESSION['flash'])): ?>
    <script>
    Swal.fire({
        icon: <?= json_encode($_SESSION['flash']['icon']) ?>,
        title: <?= json_encode($_SESSION['flash']['title']) ?>,
        text: <?= json_encode($_SESSION['flash']['text']) ?>,
        confirmButtonColor: '#6c3ce9'
    });
    </script>
    <?php
    unset($_SESSION['flash']);
    endif;
    ?>
  </body>
  <!--end::Body-->
</html>
