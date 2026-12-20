
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: profil.php");
    exit;
}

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

$nama = trim($_POST['nama'] ?? '');
$no_telp = trim($_POST['no_telp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if ($nama === '') {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Nama Kosong',
        'text' => 'Nama tidak boleh kosong.'
    ];
    header("Location: profil.php");
    exit;
}

try {
    $stmt = $koneksi->prepare("
        UPDATE profile_user
        SET nama = :nama,
            no_telp = :no_telp,
            alamat = :alamat
        WHERE id = :id
    ");

    $stmt->execute([
        'nama' => $nama,
        'no_telp' => $no_telp,
        'alamat' => $alamat,
        'id' => $_SESSION['user_id']
    ]);

    $_SESSION['nama'] = $nama;

    $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Profile Updated',
        'text' => 'Informasi pribadi berhasil diperbarui.'
    ];

} catch (Throwable $e) {
    error_log($e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Update Failed',
        'text' => 'Informasi pribadi gagal diperbarui.'
    ];
}

header("Location: profil.php");
exit;
