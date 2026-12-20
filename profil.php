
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
    SELECT id, nama, email, tanggal, no_telp, alamat
    FROM profile_user
    WHERE id = :id
    LIMIT 1
");

$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Jika data pengguna tidak ditemukan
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

// Inisial nama pengguna
$nama = trim($user['nama'] ?? '');
$namaInisial = strtoupper(substr($nama, 0, 1));

if ($namaInisial === '') {
    $namaInisial = '?';
}

// Ambil notifikasi
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$deleteError = $_SESSION['delete_error'] ?? null;
unset($_SESSION['delete_error']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | Spendly</title>

    <link rel="stylesheet" href="adminlte.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <style>
        .locked-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 600;
            color: #6c3ce9;
            background: rgba(108, 60, 233, 0.10);
            border: 1px solid rgba(108, 60, 233, 0.20);
            padding: 4px 9px;
            border-radius: 20px;
        }

        .locked-field {
            background-color: #f5f5f7 !important;
            cursor: not-allowed;
        }

        .locked-info {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 12px;
            color: #777;
            margin-top: 7px;
        }

        .locked-info i {
            color: #6c3ce9;
            margin-top: 2px;
        }
    </style>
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

            <div class="mb-3">
                <div class="rounded-circle shadow d-flex align-items-center justify-content-center mx-auto"
                     style="
                        width:120px;
                        height:120px;
                        background:linear-gradient(135deg, #6c3ce9, #a78bfa);
                        color:white;
                        font-size:48px;
                        font-weight:700;
                     ">

                    <?= htmlspecialchars($namaInisial, ENT_QUOTES, 'UTF-8') ?>

                </div>
            </div>

            <h4>
                <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?>
            </h4>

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

        <form action="action_update_profile.php" method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <!-- FULL NAME -->
            <div class="mb-3">

                <label class="form-label">
                    Full Name
                </label>

                <input
                    type="text"
                    name="nama"
                    class="form-control"
                    value="<?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?>"
                    maxlength="100"
                    required
                >

            </div>

            <!-- EMAIL -->
            <div class="mb-3">

                <label class="form-label d-flex justify-content-between align-items-center">
                    Email Address

                    <span class="locked-badge">
                        <i class="bi bi-lock-fill"></i>
                        Cannot be changed
                    </span>
                </label>

                <input
                    type="email"
                    class="form-control locked-field"
                    value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>"
                    readonly
                    aria-readonly="true"
                >

                <div class="locked-info">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>
                        Email address is permanent and cannot be changed
                        through profile settings.
                    </span>
                </div>

            </div>

            <!-- DATE OF BIRTH -->
            <div class="mb-3">

                <label class="form-label d-flex justify-content-between align-items-center">
                    Date of Birth

                    <span class="locked-badge">
                        <i class="bi bi-lock-fill"></i>
                        Cannot be changed
                    </span>
                </label>

                <input
                    type="text"
                    class="form-control locked-field"
                    value="<?= htmlspecialchars($user['tanggal'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    readonly
                    aria-readonly="true"
                >

                <div class="locked-info">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>
                        Date of birth is permanent and cannot be changed
                        through profile settings.
                    </span>
                </div>

            </div>

            <!-- PHONE NUMBER -->
            <div class="mb-3">

                <label class="form-label">
                    Phone Number
                </label>

                <input
                    type="text"
                    name="no_telp"
                    class="form-control"
                    value="<?= htmlspecialchars($user['no_telp'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    maxlength="25"
                >

            </div>

            <!-- ADDRESS -->
            <div class="mb-3">

                <label class="form-label">
                    Address
                </label>

                <textarea
                    name="alamat"
                    class="form-control"
                    rows="3"
                    maxlength="1000"
                ><?= htmlspecialchars($user['alamat'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>

            </div>

            <!-- SAVE BUTTON -->
            <button type="submit" class="btn btn-primary">

                <i class="bi bi-save me-1"></i>
                Save Changes

            </button>

        </form>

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
<div class="modal fade"
     id="deleteAccountModal"
     tabindex="-1"
     aria-labelledby="deleteAccountLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title text-danger"
                    id="deleteAccountLabel">

                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Delete Account

                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close">
                </button>

            </div>

            <form action="action_delete_account.php" method="POST">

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
                            id="deletePassword"
                            class="form-control <?= $deleteError ? 'is-invalid' : '' ?>"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <div class="invalid-feedback">
                            <?= htmlspecialchars(
                                $deleteError ?? 'Password yang kamu masukkan salah.',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit" class="btn btn-danger">

                        <i class="bi bi-trash me-1"></i>
                        Confirm Delete

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<!-- JAVASCRIPT -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<!-- FLASH NOTIFICATION -->
<?php if ($flash): ?>

<script>
Swal.fire({
    icon: <?= json_encode($flash['icon']) ?>,
    title: <?= json_encode($flash['title']) ?>,
    text: <?= json_encode($flash['text']) ?>,
    confirmButtonColor: '#6c3ce9'
});
</script>

<?php endif; ?>


<!-- AUTO OPEN DELETE MODAL IF PASSWORD WRONG -->
<?php if ($deleteError): ?>

<script>
const deleteModal = new bootstrap.Modal(
    document.getElementById('deleteAccountModal')
);

deleteModal.show();
</script>

<?php endif; ?>

</body>
</html>
