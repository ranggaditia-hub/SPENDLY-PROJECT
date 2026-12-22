
<?php

// ========================================
// DATABASE CONFIGURATION
// ========================================

$host = '127.0.0.1';
$port = '3306';
$dbname = 'spendly_db';
$username = 'root';
$password = '';

// ========================================
// DATABASE CONNECTION
// ========================================

try {

    $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

    $koneksi = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);

} catch (PDOException $e) {

    error_log('Spendly Database Error: ' . $e->getMessage());

    http_response_code(500);
    exit('Database connection failed.');

}
