<?php 
    session_start();
    include "service/database.php";

    // Pastikan sudah login
    if (!isset($_SESSION["isLogin"]) || $_SESSION["isLogin"] !== true) {
        header("location: login.php");
        exit;
    }

    //memastikan request dar tombol delete
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
        $id = isset($_POST["id"]) ?  (int)$_POST["id"] : 0;

        if ($id <= 0 ){
            //cek username agar tidak self destruct..hapus acc sendiri
            $cek = $db->prepare("SELECT username FROM users WHERE id = ?");
            $cek->bind_param("i", $id);
            $cek->execute;
            $res = $cek->get_result();
            $cek->close();

            if ($target && isset($_SESSION["username"]) && $target["username"] === $_SESSION["username"]) {
                echo "<script>alert('Tidak bisa menghapus akun yang sedang login!'); window.location='dashboard.php';</script>";
                exit;
            }
        }
    }

?>