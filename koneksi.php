<?php
$host     = "aws-0-ap-northeast-2.pooler.supabase.com"; // Ganti dengan Host dari Supabase
$port     = "5432"; // Sesuaikan port (5432 atau 6543)
$dbname   = "postgres";
$user     = "postgres.etettzxeoiglaxgxccbp"; // Ganti dengan User dari Supabase
$password = "ki7ccgg5mJo0hlCv"; // Ganti dengan Password database Anda

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;";
    $koneksi = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    // echo "Koneksi ke Supabase berhasil!";
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>