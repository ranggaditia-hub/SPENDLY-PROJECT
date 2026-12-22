
<?php
// ========================================
// 1. AUTHENTICATION CHECK
// ========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// ========================================
// 2. FETCH USER DATA
// ========================================

$stmtHeader = $koneksi->prepare("
    SELECT nama
    FROM profile_user
    WHERE id = :id
    LIMIT 1
");

$stmtHeader->execute([
    'id' => (int) $_SESSION['user_id']
]);

$headerUser = $stmtHeader->fetch(PDO::FETCH_ASSOC);

// ========================================
// 3. USER INFORMATION
// ========================================

$namaUser = trim($headerUser['nama'] ?? 'User');

if ($namaUser === '') {
    $namaUser = 'User';
}

$namaInisial = strtoupper(substr($namaUser, 0, 1));

function escapeHeader($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!-- ========================================
     4. HEADER NAVBAR
========================================= -->

<nav class="app-header navbar navbar-expand bg-body">

    <div class="container-fluid">

        <ul class="navbar-nav ms-auto">

            <li class="nav-item dropdown user-menu">

                <!-- PROFILE TRIGGER -->
                <a
                    href="#"
                    class="nav-link dropdown-toggle"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >

                    <span
                        class="user-image rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="
                            width: 35px;
                            height: 35px;
                            background: #6f42c1;
                            color: white;
                            font-weight: bold;
                            font-size: 15px;
                        "
                    >
                        <?= escapeHeader($namaInisial); ?>
                    </span>

                </a>

                <!-- DROPDOWN MENU -->
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

                    <li class="user-header text-bg-primary">

                        <div
                            class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                            style="
                                width: 70px;
                                height: 70px;
                                background: white;
                                color: #6f42c1;
                                font-size: 30px;
                                font-weight: bold;
                            "
                        >
                            <?= escapeHeader($namaInisial); ?>
                        </div>

                        <p>
                            <?= escapeHeader($namaUser); ?>
                            <small>Spendly Member</small>
                        </p>

                    </li>

                    <!-- PROFILE LINK -->
                    <li class="user-footer text-center">

                        <a
                            href="profil.php"
                            class="btn btn-default btn-flat"
                        >
                            Profile
                        </a>

                    </li>

                </ul>

            </li>

        </ul>

    </div>

</nav>
