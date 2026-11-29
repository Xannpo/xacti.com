<?php 

    include "service/database.php";
    session_start();

    $notif = "";

    if(isset($_SESSION["isLogin"])) {
        header("location: dashboard.php");
    }



    if(isset($_POST['register'])) {
        $username = $_POST['username'];
        $password =$_POST['password'];

        $hash_password = password_hash("sha256", PASSWORD_DEFAULT);
        

        try{
            $sql = "INSERT INTO users (username, password) VALUES
            ('$username','$hash_password')";

            if($db->query($sql)){
                $notif = "register berhasil";
            }else {
                $notif = "register gagal";
            }
        }catch(mysqli_sql_exception){
            $notif = "username sudah digunakan";
        }  
        $db->close(); 
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php include "layout/header.html" ?>

    <h3>daftar akun</h3>
    <i><?= $notif ?></i>
    <form action="register.php" method="post">
        <input type="text" placeholder="username" name="username"/>
        <input type="password" placeholder="password" name="password"/>
        
        <button type="submit" name="register">daftar sekarang</button>
    </form>

    <?php include "layout/footer.html" ?>
</body>
</html>