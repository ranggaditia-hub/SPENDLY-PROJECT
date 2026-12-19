<?php
include 'koneksi.php';

$username = $_POST['username'] ?? '';
$password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

$stmt = $koneksi->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
try {
    $stmt->execute([
        'username' => $username,
        'password' => $password
    ]);
    echo "<script>alert('Registrasi berhasil!'); window.location='index.php';</script>";
} catch (PDOException $e) {
    echo "Gagal registrasi: " . $e->getMessage();
}
?>