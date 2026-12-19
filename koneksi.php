<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koneksi Database MySQL</title>
</head>
<body>
    <!-- <h1>Demo Koneksi Database MySQL</h1> -->
    <?php

    //Variabel

    $conn = mysqli_connect ("localhost","root","", "latihan-1");
    if ($conn) {
        echo "OK";
    } else {
        echo "Server not connected";
    }
    ?>
</body>
</html>