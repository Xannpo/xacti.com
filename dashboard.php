<?php 

    //cek apakah user sudah login
    if(!isset($_SESSION["isLogin"]) && $_SESSION["IsLogin"] !== true) {
        header("location: login.php");
        exit;
    }

    session_start();
    if(isset($_POST['logout'])) {
        session_unset();
        session_destroy();

        header('location: login.php');
        exit;
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Belajar</title>
</head>
<body>
    <?php include "layout/header.html" ?>
    
    <h3>HeLOO selamat datang <?= $_SESSION["username"]  ?></h3>   
    <form action="dashboard.php" method="post">
        <button type="submit" name="logout">logout</button>
    </form>
    <?php include "layout/footer.html" ?>
</body>
</html>