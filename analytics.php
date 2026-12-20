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
<!-- BUKA: APP MAIN -->
<main class="app-main">

  <!-- BUKA: ANALYTICS HEADER -->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row align-items-center">

        <div class="col-sm-6">
          <h1 class="mb-1 fs-3 fw-bold">Analytics</h1>
          <p class="text-secondary mb-0">
            Analisis kondisi dan aktivitas keuanganmu.
          </p>
        </div>

        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
          <select class="form-select d-inline-block rounded-3"
                  style="width: 150px;">
            <option>December 2026</option>
            <option>November 2026</option>
            <option>October 2026</option>
          </select>
        </div>

      </div>
    </div>
  </div>
  <!-- TUTUP: ANALYTICS HEADER -->
  <!-- BUKA: APP CONTENT -->
  <div class="app-content">

    <!-- BUKA: CONTAINER FLUID -->
    <div class="container-fluid">

      <!-- BUKA: SUMMARY -->
      <h5 class="fw-bold mb-3">Ringkasan Periode</h5>

      <div class="row g-3 mb-4">

        <div class="col-lg-3 col-md-6 col-12">
          <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
              <i class="bi bi-graph-up-arrow fs-4 text-success"></i>
              <p class="text-secondary mt-3 mb-1">Total Pemasukan</p>
              <h4 class="fw-bold mb-2">Rp5.000.000</h4>
              <small class="text-success">+12,5%</small>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
          <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
              <i class="bi bi-graph-down-arrow fs-4 text-danger"></i>
              <p class="text-secondary mt-3 mb-1">Total Pengeluaran</p>
              <h4 class="fw-bold mb-2">Rp2.500.000</h4>
              <small class="text-danger">+5,2%</small>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
          <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
              <i class="bi bi-wallet2 fs-4 text-primary"></i>
              <p class="text-secondary mt-3 mb-1">Sisa Uang</p>
              <h4 class="fw-bold mb-2">Rp2.500.000</h4>
              <small class="text-secondary">Saldo periode ini</small>
            </div>
          </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12">
          <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body p-4">
              <i class="bi bi-piggy-bank fs-4"
                 style="color: #7828e8;"></i>
              <p class="text-secondary mt-3 mb-1">Saving Rate</p>
              <h4 class="fw-bold mb-2">50%</h4>
              <small class="text-secondary">Persentase tabungan</small>
            </div>
          </div>
        </div>

      </div>
      <!-- TUTUP: SUMMARY -->


      <!-- BUKA: FINANCIAL COMPARISON -->
      <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-header bg-white border-0 px-4 pt-4">
          <h5 class="fw-bold mb-1">Perbandingan Keuangan</h5>
          <p class="text-secondary small mb-0">
            Pemasukan vs pengeluaran
          </p>
        </div>

        <div class="card-body px-4">
          <div style="height: 300px;">
            <canvas id="comparisonChart"></canvas>
          </div>
        </div>

      </div>
      <!-- TUTUP: FINANCIAL COMPARISON -->


      <!-- BUKA: EXPENSE CATEGORY & FINANCIAL INSIGHT -->
      <div class="row g-3 mb-4">

        <!-- EXPENSE CATEGORY -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-header bg-white border-0 px-4 pt-4">
              <h5 class="fw-bold mb-1">
                Pengeluaran Berdasarkan Kategori
              </h5>
              <p class="text-secondary small mb-0">
                Distribusi pengeluaran.
              </p>
            </div>

            <div class="card-body px-4">
              <div style="height: 280px;">
                <canvas id="expenseCategoryChart"></canvas>
              </div>
            </div>

          </div>
        </div>
        <!-- TUTUP: EXPENSE CATEGORY -->


        <!-- FINANCIAL INSIGHT -->
        <div class="col-lg-6">
          <div class="card border-0 shadow-sm rounded-4 h-100">

            <div class="card-header bg-white border-0 px-4 pt-4">
              <h5 class="fw-bold mb-1">Financial Insight</h5>
              <p class="text-secondary small mb-0">
                Ringkasan kondisi keuanganmu.
              </p>
            </div>

            <div class="card-body p-4">

              <div class="p-3 rounded-3 mb-3"
                   style="background: #f4edff;">
                <i class="bi bi-lightbulb fs-4"
                   style="color: #7828e8;"></i>
                <h6 class="fw-bold mt-2">Saving Habit</h6>
                <p class="text-secondary small mb-0">
                  Kamu berhasil menyisihkan 50% dari pemasukan
                  pada periode ini.
                </p>
              </div>

              <div class="p-3 rounded-3"
                   style="background: #fff1f4;">
                <i class="bi bi-exclamation-circle fs-4 text-danger"></i>
                <h6 class="fw-bold mt-2">Spending Reminder</h6>
                <p class="text-secondary small mb-0">
                  Perhatikan pengeluaran agar tetap sesuai
                  dengan anggaran yang sudah dibuat.
                </p>
              </div>

            </div>
          </div>
        </div>
        <!-- TUTUP: FINANCIAL INSIGHT -->

      </div>
      <!-- TUTUP: EXPENSE CATEGORY & FINANCIAL INSIGHT -->


      <!-- BUKA: TOP SPENDING CATEGORIES -->
      <div class="row mt-4">
        <div class="col-12">

          <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

              <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                  <h5 class="fw-bold mb-1">
                    Top Spending Categories
                  </h5>
                  <p class="text-secondary mb-0 small">
                    Your highest spending categories this month
                  </p>
                </div>

                <span class="badge rounded-pill px-3 py-2"
                      style="background:#f0e8ff;color:#7828e8;">
                  December 2026
                </span>

              </div>

              <div id="topSpendingCategories"></div>

            </div>
          </div>

        </div>
      </div>
      <!-- TUTUP: TOP SPENDING CATEGORIES -->


    </div>
    <!-- TUTUP: CONTAINER FLUID -->

  </div>
  <!-- TUTUP: APP CONTENT -->

</main>
<!-- TUTUP: APP MAIN -->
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

<script>
const comparisonCanvas = document.getElementById('comparisonChart');

new Chart(comparisonCanvas, {
  type: 'bar',

  data: {
    labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],

    datasets: [
      {
        label: 'Pemasukan',
        data: [4.5, 5, 4.8, 5.8, 5.3, 5],
        backgroundColor: '#7828e8',
        borderRadius: 6,
        barThickness: 18
      },
      {
        label: 'Pengeluaran',
        data: [2.1, 3, 2.4, 3.2, 2.7, 2.5],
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
              context.parsed.y.toFixed(1) + ' juta';
          }
        }
      }
    },

    scales: {
      y: {
        beginAtZero: true,
        max: 7,
        ticks: {
          stepSize: 1,
          callback: function(value) {
            return 'Rp' + value + ' jt';
          }
        },
        grid: {
          color: '#f0edf5'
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

<script>
const expenseCategoryCanvas =
  document.getElementById('expenseCategoryChart');

new Chart(expenseCategoryCanvas, {
  type: 'doughnut',

  data: {
    labels: [
      'Makanan',
      'Transportasi',
      'Belanja',
      'Hiburan',
      'Tagihan',
      'Lainnya'
    ],

    datasets: [{
      data: [40, 25, 15, 10, 6, 4],

      backgroundColor: [
        '#7828e8',
        '#a477ed',
        '#d1b8f5',
        '#edb6d1',
        '#f3d5e4',
        '#c8c4d2'
      ],

      borderWidth: 0,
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
          boxWidth: 8,
          font: {
            size: 11
          }
        }
      },

      tooltip: {
        callbacks: {
          label: function(context) {
            return context.label + ': ' +
              context.parsed + '%';
          }
        }
      }
    }
  }
});
</script>

<script>
const spendingCategories = [
  { name: 'Food & Beverage', amount: 1000000, percentage: 40 },
  { name: 'Transportation', amount: 625000, percentage: 25 },
  { name: 'Shopping', amount: 375000, percentage: 15 },
  { name: 'Entertainment', amount: 250000, percentage: 10 },
  { name: 'Bills & Utilities', amount: 150000, percentage: 6 },
  { name: 'Others', amount: 100000, percentage: 4 }
];

const spendingContainer = document.getElementById('topSpendingCategories');

spendingContainer.innerHTML = spendingCategories.map(category => `
  <div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <span class="fw-semibold">${category.name}</span>
      <div class="text-end">
        <span class="fw-bold">
          Rp ${category.amount.toLocaleString('id-ID')}
        </span>
        <small class="text-secondary ms-2">
          ${category.percentage}%
        </small>
      </div>
    </div>

    <div class="progress" style="height: 9px; background:#f0eafa;">
      <div class="progress-bar rounded-pill"
           role="progressbar"
           style="width:${category.percentage}%; background:#7828e8;">
      </div>
    </div>
  </div>
`).join('');
</script>
  </body>
  <!--end::Body-->
</html>
