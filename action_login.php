<?php
session_start();
include 'koneksi.php';

// Cek dulu pakai loginEmail/loginPassword, kalau tidak ada fallback ke email/password
$email    = trim($_POST['loginEmail'] ?? $_POST['email'] ?? '');
$password = $_POST['loginPassword'] ?? $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo "<script>alert('Email dan password wajib diisi!'); window.location='index.php';</script>";
    exit;
}

try {
    $stmt = $koneksi->prepare("SELECT * FROM profile_user WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['email']   = $user['email'];
        $_SESSION['foto_profil'] = $user['foto_profil'] ?? null;
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<script>alert('Email atau password salah!'); window.location='index.php';</script>";
    }
} catch (PDOException $e) {
    echo "Error login: " . $e->getMessage();
}
?>