
<?php
session_start();
include 'koneksi.php';

$nama     = trim($_POST['registerNama'] ?? '');
$email    = trim($_POST['registerEmail'] ?? '');
$password = password_hash($_POST['registerPassword'] ?? '', PASSWORD_DEFAULT);
$tanggal  = !empty($_POST['registerDate']) ? $_POST['registerDate'] : null;
$no_telp  = !empty($_POST['registerTelp']) ? trim($_POST['registerTelp']) : null;
$alamat   = !empty($_POST['registerAlamat']) ? trim($_POST['registerAlamat']) : null;

try {
    $stmt = $koneksi->prepare("
        INSERT INTO profile_user (nama, email, password, tanggal, no_telp, alamat)
        VALUES (:nama, :email, :password, :tanggal, :no_telp, :alamat)
    ");

    $stmt->execute([
        'nama'     => $nama,
        'email'    => $email,
        'password' => $password,
        'tanggal'  => $tanggal,
        'no_telp'  => $no_telp,
        'alamat'   => $alamat
    ]);

        $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Registrasi Berhasil!',
        'text' => 'Akun kamu berhasil dibuat. Silakan login.'
    ];

    header("Location: index.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Registrasi Gagal!',
        'text' => 'Terjadi kesalahan. Silakan coba lagi.'
    ];

    header("Location: register.php");
    exit;
}
?>