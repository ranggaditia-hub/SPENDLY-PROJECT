
<?php

// ========================================
// 1. DATABASE CONFIGURATION
// ========================================

$host = getenv('DB_HOST');
$port = getenv('DB_PORT') ?: '5432';
$dbname = getenv('DB_NAME') ?: 'postgres';
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

// Pastikan konfigurasi wajib tersedia
if (!$host || !$user || !$password) {
    error_log("Spendly: Database environment variables are incomplete.");
    http_response_code(500);
    exit("Database configuration error.");
}

// ========================================
// 2. DATABASE CONNECTION
// ========================================

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";

    $koneksi = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 10
    ]);

} catch (PDOException $e) {
    error_log("Spendly Database Error: " . $e->getMessage());

    http_response_code(500);
    exit("Database connection failed.");
}
