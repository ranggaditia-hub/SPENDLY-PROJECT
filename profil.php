
<?php
session_start();
include 'koneksi.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Ambil data pengguna
$stmt = $koneksi->prepare("
    SELECT id, nama, email, tanggal, no_telp, alamat, foto_profil
    FROM profile_user
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $_SESSION['user_id']
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika pengguna tidak ditemukan
if (!$user) {
    $_SESSION = [];
    session_destroy();

    header("Location: index.php");
    exit;
}

// Buat CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Foto profil default
$fotoProfil = !empty($user['foto_profil'])
    ? $user['foto_profil']
    : 'assets/img/user2-160x160.jpg';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | Spendly</title>

    <link rel="stylesheet" href="adminlte.css">

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    >
</head>

<body>

    <main class="container py-5">

        <!-- PAGE HEADER -->
        <div class="mb-4">
            <h2>My Profile</h2>
            <p class="text-muted">
                Manage your personal information.
            </p>
        </div>

        <div class="card p-4">

            <!-- PROFILE HEADER -->
            <div class="text-center mb-4">

                <!-- Profile Picture -->
                <div class="mb-3">

                    <img
                        src="<?= htmlspecialchars($fotoProfil, ENT_QUOTES, 'UTF-8') ?>"
                        alt="Profile Picture"
                        class="rounded-circle shadow"
                        style="
                            width: 120px;
                            height: 120px;
                            object-fit: cover;
                        "
                    >

                </div>

                <!-- User Name -->
                <h4>
                    <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?>
                </h4>

                <!-- User Email -->
                <p class="text-muted">
                    <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
                </p>

            </div>

            <hr>

            <!-- PERSONAL INFORMATION -->
            <h5 class="mb-3">
                <i class="bi bi-person-lines-fill me-2"></i>
                Personal Information
            </h5>

            <!-- Full Name -->
            <div class="mb-3">

                <label class="form-label">Full Name</label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?>"
                    readonly
                >

            </div>

            <!-- Email -->
            <div class="mb-3">

                <label class="form-label">Email</label>

                <input
                    type="email"
                    class="form-control"
                    value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>"
                    readonly
                >

            </div>

            <!-- Date of Birth -->
            <div class="mb-3">

                <label class="form-label">Date of Birth</label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= htmlspecialchars($user['tanggal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    readonly
                >

            </div>

            <!-- Phone Number -->
            <div class="mb-3">

                <label class="form-label">Phone Number</label>

                <input
                    type="text"
                    class="form-control"
                    value="<?= htmlspecialchars($user['no_telp'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    readonly
                >

            </div>

            <!-- Address -->
            <div class="mb-3">

                <label class="form-label">Address</label>

                <textarea
                    class="form-control"
                    rows="3"
                    readonly
                ><?= htmlspecialchars($user['alamat'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

            </div>

            <hr class="my-4">

            <!-- DANGER ZONE -->
            <div class="mt-3">

                <h5 class="text-danger mb-2">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Danger Zone
                </h5>

                <p class="text-muted">
                    Deleting your account is permanent.
                    All your account data will be removed.
                </p>

                <button
                    type="button"
                    class="btn btn-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteAccountModal"
                >
                    <i class="bi bi-trash me-1"></i>
                    Delete Account
                </button>

            </div>

        </div>

    </main>


    <!-- DELETE ACCOUNT MODAL -->
    <div
        class="modal fade"
        id="deleteAccountModal"
        tabindex="-1"
        aria-labelledby="deleteAccountLabel"
        aria-hidden="true"
    >

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">

                    <h5 class="modal-title text-danger" id="deleteAccountLabel">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Delete Account
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                </div>

                <!-- Delete Form -->
                <form action="action_delete_account.php" method="POST">

                    <!-- CSRF Token -->
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <div class="modal-body">

                        <p>
                            Are you sure you want to delete your account?
                            This action cannot be undone.
                        </p>

                        <div class="mb-3">

                            <label class="form-label">
                                Confirm Your Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                        </div>

                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="btn btn-danger"
                        >
                            <i class="bi bi-trash me-1"></i>
                            Confirm Delete
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>


    <!-- BOOTSTRAP JAVASCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
