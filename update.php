<?php 
    session_start();
    include "service/database.php";

    if (!isset($_SESSION["isLogin"]) || $_SESSION["isLogin"] !== true) {
        header("location: login.php");
        exit;
    }

    $id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
    if ($id <= 0 ){
        header("location: dashboard.php");
        exit;
    }

    $notif = "";

   //proses update
   if (isset($_POST['update'])) {
    $username_baru = trim($_POST['username']);
    $password_baru = $_POST['password'];

    if ($username_baru === "") {
        $notif = "Username tidak boleh kosong";
    } else {
        try {
            if ($password_baru !== "") {
                $hash_password = password_hash($password_baru, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
                $stmt->bind_param("ssi", $username_baru, $hash_password, $id);
            } else {
                $stmt = $db->prepare("UPDATE users SET username = ? WHERE id = ?");
                $stmt->bind_param("si", $username_baru, $id);
            }

            if ($stmt->execute()) {
                $notif = "Data berhasil di update";
            } else {
                $notif = "Data gagal di update";
            }
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            $notif = "Gagal update: kemungkinan username sudah dipakai";
        }
    }
   } 

   //ambil data dari user
   $stmt = $db->prepare("SELECT id, username FROM users WHERE id = ?");
   $stmt->bind_param("i", $id);
   $stmt->execute();
   $result = $stmt->get_result();
   $user = $result->fetch_assoc();
   $stmt->close();

   if (!$user) {
    header("location: dashboard.php");
    exit;
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update data</title>
</head>
<body>
    <?php include "layout/header.html" ?>

    <main>
        <h3>Edit Data User</h3>
        <i><?= htmlspecialchars($notif) ?></i>

        <form action="update.php?id=<?= $id ?>" method="post">
            <input type="hidden" name="id" value="<?= $id ?>" />

            <label>Username:</label><br>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required /><br><br>

            <label>Password Baru (kosongkan jika tidak ingin mengubah):</label><br>
            <input type="password" name="password" placeholder="Masukkan password baru..." /><br><br>

            <button type="submit" name="update">Simpan Perubahan</button>
        </form>

        <br>
        <a href="dashboard.php">&larr; Kembali ke Dashboard</a>
    </main>

    <?php include "layout/footer.html" ?>
</body>
</html>