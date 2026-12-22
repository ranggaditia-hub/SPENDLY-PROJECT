
<?php
session_start();
require_once 'koneksi.php';

// ========================================
// 1. AMBIL INPUT
// ========================================

$nama = trim($_POST['registerNama'] ?? '');
$email = trim($_POST['registerEmail'] ?? '');
$passwordRaw = $_POST['registerPassword'] ?? '';

$tanggal = !empty($_POST['registerDate'])
    ? $_POST['registerDate']
    : null;

$no_telp = !empty($_POST['registerTelp'])
    ? trim($_POST['registerTelp'])
    : null;

$alamat = !empty($_POST['registerAlamat'])
    ? trim($_POST['registerAlamat'])
    : null;

// ========================================
// 2. VALIDASI
// ========================================

if ($nama === '' || $email === '' || $passwordRaw === '') {
    $_SESSION['flash'] = [
        'icon' => 'warning',
        'title' => 'Data Tidak Lengkap',
        'text' => 'Nama, email, dan password wajib diisi.'
    ];

    header("Location: register.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash'] = [
        'icon' => 'warning',
        'title' => 'Email Tidak Valid',
        'text' => 'Masukkan alamat email yang benar.'
    ];

    header("Location: register.php");
    exit;
}

// ========================================
// 3. HASH PASSWORD
// ========================================

$password = password_hash($passwordRaw, PASSWORD_DEFAULT);

// ========================================
// 4. SIMPAN DATA
// ========================================

try {
    $stmt = $koneksi->prepare("
        INSERT INTO profile_user
        (nama, email, password, tanggal, no_telp, alamat)
        VALUES
        (:nama, :email, :password, :tanggal, :no_telp, :alamat)
    ");

    $stmt->execute([
        'nama' => $nama,
        'email' => $email,
        'password' => $password,
        'tanggal' => $tanggal,
        'no_telp' => $no_telp,
        'alamat' => $alamat
    ]);

    $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Registrasi Berhasil!',
        'text' => 'Akun kamu berhasil dibuat. Silakan login.'
    ];

    header("Location: index.php");
    exit;

} catch (PDOException $e) {

    error_log("Spendly Registration Error: " . $e->getMessage());

    // MySQL duplicate entry
    if ($e->getCode() === '23000' &&
        ($e->errorInfo[1] ?? null) == 1062) {

        $_SESSION['flash'] = [
            'icon' => 'warning',
            'title' => 'Email Sudah Terdaftar',
            'text' => 'Gunakan alamat email lainnya.'
        ];

    } else {
        $_SESSION['flash'] = [
            'icon' => 'error',
            'title' => 'Registrasi Gagal!',
            'text' => 'Terjadi kesalahan. Silakan coba lagi.'
        ];
    }

    header("Location: register.php");
    exit;
}
