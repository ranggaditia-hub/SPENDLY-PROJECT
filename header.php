<nav class="app-header navbar navbar-expand bg-body">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::End Navbar Links-->
    <ul class="navbar-nav ms-auto">
      <!--begin::User Menu Dropdown-->
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <img
            src="assets/img/user2-160x160.jpg"
            class="user-image rounded-circle shadow"
            alt="<?php echo htmlspecialchars($_SESSION['nama'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?>"
          />
          <span class="d-none d-xl-inline">
            <?php echo htmlspecialchars($_SESSION['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
          </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <!--begin::User Image-->
          <li class="user-header text-bg-primary">
            <img
              src="assets/img/user2-160x160.jpg"
              class="rounded-circle shadow"
              alt="<?php echo htmlspecialchars($_SESSION['nama'] ?? 'User', ENT_QUOTES, 'UTF-8'); ?>"
            />
            <p>
              <?php echo htmlspecialchars($_SESSION['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
              <small>Member since Nov. 2023</small>
            </p>
          </li>
          <!--end::User Image-->
          <!--begin::Menu Footer-->
          <li class="user-footer">
            <a href="#" class="btn btn-outline-secondary">Profile</a>
            <button type="button" class="btn btn-outline-danger float-end">Sign out</button>
          </li>
          <!--end::Menu Footer-->
        </ul>
      </li>
      <!--end::User Menu Dropdown-->
    </ul>
    <!--end::End Navbar Links-->
  </div>
  <!--end::Container-->
</nav>