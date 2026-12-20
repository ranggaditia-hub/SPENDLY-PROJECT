
<?php
session_start();
include 'koneksi.php';

// Ambil data dari form login
$email = trim($_POST['loginEmail'] ?? $_POST['email'] ?? '');
$password = $_POST['loginPassword'] ?? $_POST['password'] ?? '';


// 1. Validasi input kosong
if ($email === '' || $password === '') {
    $_SESSION['flash'] = [
        'icon' => 'warning',
        'title' => 'Login Gagal',
        'text' => 'Email dan password wajib diisi.'
    ];

    header("Location: index.php");
    exit;
}


try {
    // 2. Cari akun berdasarkan email
    $stmt = $koneksi->prepare("
        SELECT id, nama, email, password, foto_profil
        FROM profile_user
        WHERE email = :email
        LIMIT 1
    ");

    $stmt->execute([
        'email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);


    // 3. Periksa apakah akun terdaftar
    if (!$user) {
        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Akun Belum Terdaftar',
            'text' => 'Email ini belum terdaftar di Spendly.'
        ];

        header("Location: index.php");
        exit;
    }


    // 4. Periksa password
    if (!password_verify($password, $user['password'])) {
        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Password Salah',
            'text' => 'Password yang kamu masukkan tidak sesuai.'
        ];

        header("Location: index.php");
        exit;
    }


    // 5. Login berhasil
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['foto_profil'] = $user['foto_profil'] ?? null;

    header("Location: dashboard.php");
    exit;


} catch (PDOException $e) {

    // Catat error untuk pemeriksaan
    error_log($e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Terjadi Kesalahan',
        'text' => 'Tidak dapat memproses login. Silakan coba kembali.'
    ];

    header("Location: index.php");
    exit;
}
