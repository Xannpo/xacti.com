<?php 
    session_start();
    include "service/database.php";

    // Pastikan sudah login
    if (!isset($_SESSION["isLogin"]) || $_SESSION["isLogin"] !== true) {
        header("location: login.php");
        exit;
    }

    // Pastikan request datang dari form POST tombol hapus
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

        if ($id > 0) {
            // Cek username target agar tidak menghapus akun sendiri yang sedang aktif
            $cek = $db->prepare("SELECT username FROM users WHERE id = ?");
            $cek->bind_param("i", $id);
            $cek->execute();
            $res = $cek->get_result();
            $target = $res->fetch_assoc();
            $cek->close();

            if ($target && isset($_SESSION["username"]) && $target["username"] === $_SESSION["username"]) {
                echo "<script>alert('Tidak bisa menghapus akun yang sedang login!'); window.location='dashboard.php';</script>";
                exit;
            }

            // Hapus data menggunakan prepared statement
            $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                echo "<script>alert('Data berhasil dihapus!'); window.location='dashboard.php';</script>";
            } else {
                echo "<script>alert('Gagal menghapus data.'); window.location='dashboard.php';</script>";
            }

            $stmt->close();
            $db->close();
            exit;
        }
    }

    header("location: dashboard.php");
    exit;
?>