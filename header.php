
<?php
$fotoProfil = !empty($_SESSION['foto_profil'])
    ? $_SESSION['foto_profil']
    : 'assets/img/user2-160x160.jpg';
?>

<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">

        <ul class="navbar-nav ms-auto">

            <li class="nav-item dropdown user-menu">

                <!-- Profile Trigger -->
                <a href="#" class="nav-link dropdown-toggle"
                   data-bs-toggle="dropdown">

                    <img
                        src="<?= htmlspecialchars($fotoProfil, ENT_QUOTES, 'UTF-8') ?>"
                        class="user-image rounded-circle shadow"
                        alt="Profile Picture"
                    >

                    <span class="d-none d-xl-inline">
                        <?= htmlspecialchars($_SESSION['nama'] ?? 'User', ENT_QUOTES, 'UTF-8') ?>
                    </span>

                </a>

                <!-- Dropdown Menu -->
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                    <!-- User Image -->
                    <li class="user-header text-bg-primary">

                        <img
                            src="<?= htmlspecialchars($fotoProfil, ENT_QUOTES, 'UTF-8') ?>"
                            class="rounded-circle shadow"
                            alt="Profile Picture"
                        >

                        <p>
                            <?= htmlspecialchars($_SESSION['nama'] ?? 'User', ENT_QUOTES, 'UTF-8') ?>
                            <small>Spendly Member</small>
                        </p>

                    </li>

                    <!-- Menu Footer -->
                    <li class="user-footer text-center">

                        <a href="profil.php"
                           class="btn btn-outline-secondary">
                            Profile
                        </a>

                    </li>

                </ul>

            </li>

        </ul>

    </div>
</nav>
