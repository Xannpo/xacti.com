<?php 
    session_start();
    //memastikan sudha login agar bisa masuk
    if(!isset($_SESSION["isLogin"])) {
        header("location: login.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Data</title>
</head>
<body>
    <?php include "layout/header.html" ?>

    <h3>Tambah data baru</h3>

    <form action="create.php" method="post">
        <label>Nama:</label>
        <input type="text" name="nama" placeholder="Masukan nama..." required /><br><br>

        <label>Password:</label>
        <input type="text" name="password" placeholder="Masukan alamat..." required /><br><br>

        <button type="submit" name="simpan">Simpan data</button>
    </form>

    <br>
    <a href="dashboard.php">&larr; kembali ke Dashboard</a>
    <!--&larr = display lefr arrow -->

    <?php
        //proses nyimpan data langsung di dalam file yg sama
        include "service/database.php";

        if(isset($_POST['simpan'])) {
            $nama = $_POST['nama'];
            $password = $_POST['password'];

            $hash_password = password_hash($password, PASSWORD_DEFAULT);

            //prepare stmt untuk sql injection
            $stmt = $db->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $nama, $hash_password);

            if($stmt->execute()) {
                echo "Data berhasil ditambah";
            } else {
                echo "Gagal menambah data";
            }
            $stmt->close();
            $db->close();
        }



    ?>

    <?php include"layout/footer.html" ?>
</body>
</html>