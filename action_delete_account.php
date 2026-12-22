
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
        'text' => 'Please try again.'
    ];

    header("Location: profil.php");
    exit;
}

// ========================================
// 4. PASSWORD VALIDATION
// ========================================

$password = $_POST['password'] ?? '';

if (!is_string($password) || $password === '') {
    $_SESSION['delete_error'] = 'Password cannot be empty.';

    header("Location: profil.php");
    exit;
}

try {

    // ========================================
    // 5. GET USER
    // ========================================

    $stmt = $koneksi->prepare("
        SELECT id, password
        FROM profile_user
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        ':id' => $userId
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        $_SESSION['delete_error'] = 'Incorrect password.';

        header("Location: profil.php");
        exit;
    }

    // ========================================
    // 6. DELETE ACCOUNT TRANSACTION
    // ========================================

    $koneksi->beginTransaction();

    $delete = $koneksi->prepare("
        DELETE FROM profile_user
        WHERE id = :id
    ");

    $delete->execute([
        ':id' => $userId
    ]);

    if ($delete->rowCount() !== 1) {
        throw new RuntimeException('Account deletion failed.');
    }

    $koneksi->commit();

    // ========================================
    // 7. DESTROY SESSION
    // ========================================

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax'
            ]
        );
    }

    session_destroy();

    // ========================================
    // 8. REDIRECT
    // ========================================

    header("Location: index.php?deleted=1");
    exit;

} catch (Throwable $e) {

    if ($koneksi->inTransaction()) {
        $koneksi->rollBack();
    }

    error_log('Spendly Account Deletion Error: ' . $e->getMessage());

    $_SESSION['flash'] = [
        'icon' => 'error',
        'title' => 'Account Deletion Failed',
        'text' => 'Unable to delete your account. Please try again.'
    ];

    header("Location: profil.php");
    exit;
}
