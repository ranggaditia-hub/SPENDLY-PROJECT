
<?php
session_start();
require_once 'koneksi.php';

// ========================================
// 1. AUTHENTICATION
// ========================================

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$userId = (int) $_SESSION['user_id'];

// ========================================
// 2. REQUEST METHOD
// ========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: profil.php");
    exit;
}

// ========================================
// 3. CSRF VALIDATION
// ========================================

if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Invalid Request',
        'text' => 'Your request could not be verified. Please try again.'
    ];

    header("Location: profil.php");
    exit;
}

// ========================================
// 4. INPUT VALIDATION
// ========================================

$nama = trim($_POST['nama'] ?? '');
$noTelp = trim($_POST['no_telp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

$namaLength = function_exists('mb_strlen')
    ? mb_strlen($nama, 'UTF-8')
    : strlen($nama);

$phoneLength = strlen($noTelp);

if ($nama === '') {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Name Required',
        'text' => 'Full name cannot be empty.'
    ];

    header("Location: profil.php");
    exit;
}

if ($namaLength > 100) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Name Too Long',
        'text' => 'Full name cannot exceed 100 characters.'
    ];

    header("Location: profil.php");
    exit;
}

if ($phoneLength > 20) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Phone Number Too Long',
        'text' => 'Phone number cannot exceed 20 characters.'
    ];

    header("Location: profil.php");
    exit;
}

if (strlen($alamat) > 65535) {
    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Address Too Long',
        'text' => 'Address exceeds the allowed length.'
    ];

    header("Location: profil.php");
    exit;
}

// ========================================
// 5. UPDATE PROFILE
// ========================================

try {
    $stmt = $koneksi->prepare("
        UPDATE profile_user
        SET
            nama = :nama,
            no_telp = :no_telp,
            alamat = :alamat
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ':nama' => $nama,
        ':no_telp' => $noTelp !== '' ? $noTelp : null,
        ':alamat' => $alamat !== '' ? $alamat : null,
        ':id' => $userId
    ]);

    $_SESSION['nama'] = $nama;

    $_SESSION['flash'] = [
        'icon' => 'success',
        'title' => 'Profile Updated',
        'text' => 'Your personal information has been updated successfully.'
    ];

} catch (Throwable $e) {

    error_log('Spendly Profile Update Error: ' . $e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Update Failed',
        'text' => 'Unable to update your profile. Please try again.'
    ];
}

// ========================================
// 6. REDIRECT
// ========================================

header("Location: profil.php");
exit;
