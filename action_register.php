<?php
    require('koneksi.php');
    $nama=$_POST['registerNama'];
    $email=$_POST['registerEmail'];
    $password=$_POST['registerPassword'];
    $tgl_lahir=$_POST['registerDate'];
    $telepon=$_POST['registerTelp'];
    $alamat=$_POST['registerAlamat'];
    
    $hasil = mysqli_query($conn, "INSERT INTO `tb_user`(`nama_lengkap`, `email`, `password`, `tgl_lahir`, `no_telp`, `alamat`) VALUES ('$nama','$email','$password','$tgl_lahir','$telepon','$alamat')");
    if ($hasil) {
        echo "
        <script>
        window.alert('Berhasil');
        </script>
        ";
        header ("Location: index.php");
    } else {
        echo "
        <script>
        window.alert('Gagal');
        </script>
        ";
        header ("Location: register.php");
    }
?>