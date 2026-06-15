<?php
include '../../config/db.php';
include '../../includes/auth.php';

if (isset($_POST['unggah'])) {
    $nama   = $_POST['nama'];
    $jk     = $_POST['jk'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['telp'];
    $id_ddv = $_POST['id_ddv'];

    mysqli_query($conn, "INSERT INTO relawan (nama_lengkap, jenis_kelamin, alamat, no_telepon, id_ddv) 
                        VALUES ('$nama', '$jk', '$alamat', '$telp', '$id_ddv')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Relawan - DDV Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <div class="sidebar-logo">DDVVolunteer</div>
        <nav>
            <a href="../dashboard.php">📊 Dashboard</a>
            <a href="index.php" class="active">👥 Relawan</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Tambahkan Relawan</h1>
        </div>

        <div class="table-container" style="max-width: 600px;">
            <form method="POST">
                <div class="form-group">
                    <label>NAMA RELAWAN</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama relawan" required>
                </div>
                <div class="form-group">
                    <label>JENIS KELAMIN</label>
                    <select name="jk" class="form-control">
                        <option value="LAKI-LAKI">Laki-laki</option>
                        <option value="PEREMPUAN">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>ALAMAT</label>
                    <input type="text" name="alamat" class="form-control" placeholder="Contoh: Jl. Singkil Dua">
                </div>
                <div class="form-group">
                    <label>NO TELEPON</label>
                    <input type="text" name="telp" class="form-control" placeholder="08xxxx">
                </div>
                <div class="form-group">
                    <label>ID DDV</label>
                    <input type="text" name="id_ddv" class="form-control" placeholder="Contoh: 250400342">
                </div>
                <button type="submit" name="unggah" class="btn-primary">UNGGAH DATA</button>
                <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none;">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>