
<?php
session_start();

// ========================================
// 1. CLEAR SESSION DATA
// ========================================

$_SESSION = [];

// ========================================
// 2. DELETE SESSION COOKIE
// ========================================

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

// ========================================
// 3. DESTROY SESSION
// ========================================

session_destroy();

// ========================================
// 4. REDIRECT
// ========================================

header("Location: index.php");
exit;
