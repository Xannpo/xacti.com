<?php
// Mendefinisikan ROOTPATH sebagai path ke direktori root proyek
define('ROOTPATH', $_SERVER['DOCUMENT_ROOT'] . '/RPL4_Indomaret');
include ROOTPATH . '/includes/header.php';
?>
<center style="margin-top: 50px;">
    <h1>Tambah Data Kasir</h1>
    <!-- cara 1 -->
    <!-- <form action="../../process/cashiers_process.php" method="post"> -->
    <!-- cara 2 -->
    <form action="/RPL4_Indomaret/process/cashiers_process.php" method="post">
        <input type="hidden" name="action" value="add">
        <div class="input-group">
            <input type="text" name="nama_kasir" id="username" class="custom-input" placeholder="Masukkan nama Kasir..."
                required>
            <input type="number" name="no_telp" id="no_telp" class="custom-input"
                placeholder="Masukkan nomor telepon Kasir..." required>
            <input type="text" name="alamat" id="alamat" class="custom-input" placeholder="Masukkan alamat Kasir..."
                required>
            <input type="radio" name="gender" value="female" required>female
            <input type="radio" name="gender" value="male" readonly>male    
        </div>
        <button type="submit" class="btn btn-primary">Tambah Kasir</button>
    </form>
</center>

<?php
include ROOTPATH . '/includes/footer.php';
?>

