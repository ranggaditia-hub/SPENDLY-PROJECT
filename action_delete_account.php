
<?php
session_start();
include 'koneksi.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Pastikan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: profil.php");
    exit;
}

// Validasi CSRF
if (
    !isset($_POST['csrf_token'], $_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Permintaan Tidak Valid',
        'text' => 'Silakan coba kembali.'
    ];

    header("Location: profil.php");
    exit;
}

$password = $_POST['password'] ?? '';

if ($password === '') {
    $_SESSION['delete_error'] = 'Password tidak boleh kosong.';
    header("Location: profil.php");
    exit;
}

try {

    // Ambil data pengguna
    $stmt = $koneksi->prepare("
        SELECT id, password
        FROM profile_user
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        'id' => $_SESSION['user_id']
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verifikasi password
    if (!$user || !password_verify($password, $user['password'])) {
        $_SESSION['delete_error'] = 'Password yang kamu masukkan salah.';
        header("Location: profil.php");
        exit;
    }

    // Hapus akun dari database
    $delete = $koneksi->prepare("
        DELETE FROM profile_user
        WHERE id = :id
    ");

    $delete->execute([
        'id' => $user['id']
    ]);

    // Kosongkan session lama
    $_SESSION = [];

    // Regenerasi ID session
    session_regenerate_id(true);

    // Buat notifikasi
    $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Account Deleted',
        'text' => 'Akun Spendly kamu berhasil dihapus.'
    ];

    // Redirect ke halaman login
    header("Location: index.php");
    exit;

} catch (Throwable $e) {

    error_log($e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Gagal Menghapus Akun',
        'text' => 'Akun tidak dapat dihapus. Silakan coba kembali.'
    ];

    header("Location: profil.php");
    exit;
}
