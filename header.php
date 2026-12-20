
<?php
$namaUser = $_SESSION['nama'] ?? 'User';
$namaInisial = strtoupper(substr(trim($namaUser), 0, 1));

if ($namaInisial === '') {
    $namaInisial = 'U';
}
?>

<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">

        <ul class="navbar-nav ms-auto">

            <li class="nav-item dropdown user-menu">

                <!-- Profile Trigger -->
                <a href="#" class="nav-link dropdown-toggle"
                   data-bs-toggle="dropdown">

                    <span
                        class="user-image rounded-circle shadow d-inline-flex align-items-center justify-content-center"
                        style="
                            width:35px;
                            height:35px;
                            background:linear-gradient(135deg, #6c3ce9, #a78bfa);
                            color:white;
                            font-weight:700;
                            font-size:15px;
                        "
                    >
                        <?= htmlspecialchars($namaInisial, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <span class="d-none d-xl-inline">
                        <?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                </a>

                <!-- Dropdown Menu -->
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                    <!-- User Header -->
                    <li class="user-header text-bg-primary">

                        <div
                            class="rounded-circle shadow d-flex align-items-center justify-content-center mx-auto"
                            style="
                                width:90px;
                                height:90px;
                                background:rgba(255,255,255,0.2);
                                border:3px solid white;
                                color:white;
                                font-size:36px;
                                font-weight:700;
                            "
                        >
                            <?= htmlspecialchars($namaInisial, ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <p>
                            <?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8') ?>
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
