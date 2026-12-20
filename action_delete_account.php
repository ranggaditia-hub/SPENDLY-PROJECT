
<?php
session_start();
include 'koneksi.php';

// Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Hanya menerima POST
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

// Ambil password dari form
$password = $_POST['password'] ?? '';

if ($password === '') {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Password Kosong',
        'text' => 'Masukkan password terlebih dahulu.'
    ];

    header("Location: profil.php");
    exit;
}

try {
    // Ambil data akun pengguna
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

    if (!$user) {
        throw new Exception('Akun tidak ditemukan.');
    }

    // Verifikasi password
    if (!password_verify($password, $user['password'])) {
        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Password Salah!',
            'text' => 'Password yang kamu masukkan tidak sesuai.'
        ];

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

    // Hapus session lama
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    // Buat session baru untuk pesan keberhasilan
    session_start();

    $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Account Deleted',
        'text' => 'Akun Spendly kamu berhasil dihapus.'
    ];

    header("Location: index.php");
    exit;

} catch (Exception $e) {
    error_log($e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Gagal Menghapus Akun',
        'text' => 'Akun tidak dapat dihapus. Periksa apakah masih ada data terkait.'
    ];

    header("Location: profil.php");
    exit;
}
