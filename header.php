
<?php
// ========================================
// 1. AMBIL DATA USER TERBARU
// ========================================

$stmtHeader = $koneksi->prepare("
    SELECT nama
    FROM profile_user
    WHERE id = :id
    LIMIT 1
");

$stmtHeader->execute([
    'id' => $_SESSION['user_id']
]);

$headerUser = $stmtHeader->fetch(PDO::FETCH_ASSOC);

$namaUser = $headerUser['nama'] ?? 'User';

$namaInisial = strtoupper(substr(trim($namaUser), 0, 1));

if ($namaInisial === '') {
    $namaInisial = 'U';
}
?>

<!-- ========================================
     2. HEADER NAVBAR
========================================= -->

<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">

        <ul class="navbar-nav ms-auto">

            <li class="nav-item dropdown user-menu">

                <!-- PROFILE TRIGGER -->
                <a href="#"
                   class="nav-link dropdown-toggle"
                   data-bs-toggle="dropdown">

                    <span class="user-image rounded-circle d-inline-flex align-items-center justify-content-center"
                          style="
                              width: 35px;
                              height: 35px;
                              background: #6f42c1;
                              color: white;
                              font-weight: bold;
                              font-size: 15px;
                          ">
                        <?= htmlspecialchars($namaInisial) ?>
                    </span>

                </a>

                <!-- DROPDOWN MENU -->
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                    <li class="user-header text-bg-primary">

                        <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                             style="
                                 width: 70px;
                                 height: 70px;
                                 background: white;
                                 color: #6f42c1;
                                 font-size: 30px;
                                 font-weight: bold;
                             ">
                            <?= htmlspecialchars($namaInisial) ?>
                        </div>

                        <p>
                            <?= htmlspecialchars($namaUser) ?>
                            <small>Spendly Member</small>
                        </p>

                    </li>

                    <!-- PROFILE LINK -->
                    <li class="user-footer text-center">

                        <a href="profil.php"
                           class="btn btn-default btn-flat">
                            Profile
                        </a>

                    </li>

                </ul>

            </li>

        </ul>

    </div>
</nav>
