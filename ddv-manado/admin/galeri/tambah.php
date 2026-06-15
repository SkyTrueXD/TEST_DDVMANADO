<?php
include '../../config/db.php';
include '../../includes/auth.php';

if (isset($_POST['unggah'])) {
    $judul = $_POST['judul'];
    $tgl   = date('Y-m-d');
    
    $foto_name = $_FILES['foto']['name'];
    $foto_tmp  = $_FILES['foto']['tmp_name'];
    $unique_name = time() . "_" . $foto_name;

    if (move_uploaded_file($foto_tmp, "../../assets/uploads/galeri/" . $unique_name)) {
        mysqli_query($conn, "INSERT INTO galeri (judul_galeri, file_media, tanggal_upload) 
                            VALUES ('$judul', '$unique_name', '$tgl')");
        header("Location: index.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Galeri - DDV Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <div class="sidebar-logo">DDVVolunteer</div>
        <nav><a href="index.php" class="active">🖼️ Galeri</a></nav>
    </div>

    <div class="main-content">
        <div class="header"><h1>Tambahkan Galeri</h1></div>
        <div class="table-container" style="max-width: 500px;">
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>FOTO DOKUMENTASI</label>
                    <input type="file" name="foto" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>JUDUL KEGIATAN / FOTO</label>
                    <input type="text" name="judul" class="form-control" placeholder="Contoh: Dokumentasi Sinekloppedia" required>
                </div>
                <button type="submit" name="unggah" class="btn-primary">UNGGAH KE GALERI</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>