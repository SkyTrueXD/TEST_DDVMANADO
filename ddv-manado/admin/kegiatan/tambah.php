<?php
include '../../config/db.php';
include '../../includes/auth.php';

if (isset($_POST['unggah'])) {
    $nama    = mysqli_real_escape_string($conn, $_POST['nama_kegiatan']);
    $tanggal = $_POST['tanggal'];
    $lokasi  = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $desc    = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Logika Upload Foto
    $foto_name = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    $unique_name = time() . "_" . $foto_name; // Biar nama file tidak sama

    if (move_uploaded_file($foto_tmp, "../../assets/uploads/kegiatan/" . $unique_name)) {
        mysqli_query($conn, "INSERT INTO kegiatan (nama_kegiatan, tanggal_kegiatan, lokasi, deskripsi, foto_kegiatan) 
                            VALUES ('$nama', '$tanggal', '$lokasi', '$desc', '$unique_name')");
        header("Location: index.php");
    } else {
        echo "<script>alert('Gagal mengupload gambar!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kegiatan - DDVolunteer Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <div class="sidebar-logo">DDVolunteer</div>
        <nav><a href="index.php" class="active">🤝 Kegiatan</a></nav>
    </div>

    <div class="main-content">
        <div class="header"><h1>Tambahkan Kegiatan</h1></div>

        <div class="table-container" style="max-width: 700px;">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>FOTO SAMPUL KEGIATAN</label>
                    <input type="file" name="foto" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>NAMA KEGIATAN</label>
                    <input type="text" name="nama_kegiatan" class="form-control" placeholder="Contoh: Sehari Bareng Yatim" required>
                </div>
                <div class="form-group">
                    <label>TANGGAL PELAKSANAAN</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>LOKASI</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Megamall Manado">
                </div>
                <div class="form-group">
                    <label>DESKRIPSI RINGKAS</label>
                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tulis rincian kegiatan..."></textarea>
                </div>
                <button type="submit" name="unggah" class="btn-primary">UNGGAH KEGIATAN</button>
                <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none; font-size:14px;">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>