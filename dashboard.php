<?php 
    session_start();
    include "service/database.php";

    // Cek apakah user sudah login
    if (!isset($_SESSION["isLogin"]) || $_SESSION["isLogin"] !== true) {
        header("location: login.php");
        exit;
    }

    // Proses logout
    if (isset($_POST['logout'])) {
        session_unset();
        session_destroy();
        header("location: login.php");
        exit;
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <!-- 1. Bagian Header -->
    <?php include "layout/header.html" ?>
    
    <!-- 2. Bungkus Konten Utama dengan Container/Main agar strukturnya terisolasi -->
    <main style="padding: 20px;">
        
        <!-- Bagian Informasi User & Logout -->
        <section class="welcome-section">
            <h3>Halo, selamat datang <?= ($_SESSION["username"]) ?>!</h3>   
            <form action="dashboard.php" method="post">
                <button type="submit" name="logout">Logout</button>
            </form>
        </section>

        <hr style="margin: 20px 0;">

        <!-- Bagian Konten Tabel Data -->
        <section class="data-section">
            <h3>Daftar Akun yang Terdaftar</h3>
            <p>
                <a href="create.php">+ Tambah Data Baru</a>
            </p>

            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        $no = 1;
                        $query = "SELECT * FROM users";
                        $result = $db->query($query);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $id = (int)$row["id"];
                                $username_row = htmlspecialchars($row["username"], ENT_QUOTES, 'UTF-8');

                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . $username_row . "</td>";
                                echo "<td>";
                                echo "<a href='update.php?id=" . $id . "'>Edit</a> | ";
                                echo "<form action='delete.php' method='post' style='display:inline;' onsubmit=\"return confirm('Yakin ingin menghapus user " . $username_row . "?');\">";
                                echo "<input type='hidden' name='id' value='" . $id . "'>";
                                echo "<button type='submit' name='delete'>Hapus</button>";
                                echo "</form>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='2'>Belum ada data.</td></tr>";
                        }
                    ?>
                </tbody>
            </table>
        </section>

    </main>

    <!-- 3. Bagian Footer -->
    <?php include "layout/footer.html" ?>
</body>
</html>