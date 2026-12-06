<?php 

    include "service/database.php";
    session_start();

    $notifLogin = "";

    if(isset($_SESSION["isLogin"]) && $_SESSION["isLogin"] === true) {
        header("location: dashboard.php");
        exit;
    }
    //testestes

    if(isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $hash_password = hash("sha256", $password);

        #$sql = "SELECT * FROM users WHERE username = '$username'";

        $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows >0) {
            $data = $result->fetch_assoc();

            if(password_verify($password, $data["password"])) {
                $_SESSION["username"] = $data["username"];
                $_SESSION["isLogin"] = true;

                header("location: dashboard.php");
                exit;
            }
        }
        $notifLogin = "usename atau password salah";
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar</title>
</head>
<body>
    
    <?php include "layout/header.html" ?>

    <h3>LOGIN</h3>
    <i><?= $notifLogin ?></i>
    <form action="login.php" method="POST">
        <input type="text" placeholder="username" name="username"/>
        <input type="password" placeholder="password" name="password"/>
        <button type="submit" name="login">Login</button>
    </form>

    <?php include "layout/footer.html" ?>
</body>
</html>