<?php
include '../../config/db.php';
include '../../includes/auth.php';

// Ambil data profil dari database (ID 1)
$data = mysqli_query($conn, "SELECT * FROM profil WHERE id_profil = 1");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $desc   = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $visi   = mysqli_real_escape_string($conn, $_POST['visi']);
    $misi   = mysqli_real_escape_string($conn, $_POST['misi']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telp   = mysqli_real_escape_string($conn, $_POST['kontak']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);

    $update = mysqli_query($conn, "UPDATE profil SET 
                nama_organisasi = '$nama',
                deskripsi = '$desc',
                visi = '$visi',
                misi = '$misi',
                alamat = '$alamat',
                kontak = '$telp',
                media_sosial = '$email'
                WHERE id_profil = 1");
                
    if ($update) {
        echo "<script>alert('Profil Organisasi Berhasil Diperbarui!'); window.location='index.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Profil Organisasi - DDVolunteer Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <div class="sidebar-logo">DDVolunteer</div>
        <div style="font-size: 11px; font-weight: 800; color: #a0aec0; letter-spacing: 1px; margin: 15px 0 10px 15px; text-transform: uppercase;">MANAJEMEN</div>
        <nav>
            <a href="../dashboard.php">📊 Dashboard</a>
            <a href="../relawan/index.php">👥 Relawan</a>
            <a href="../kegiatan/index.php">🤝 Kegiatan</a>
            <a href="../galeri/index.php">🖼️ Galeri</a>
            <a href="index.php" class="active">🏢 Profil Organisasi</a>
        </nav>
        <a href="../../logout.php" class="btn-logout" style="color: red; text-decoration: none; font-weight: bold; text-align: center; margin-top: auto; padding-top: 15px; border-top: 1.5px solid #eaeaea;">Keluar</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>PROFIL ORGANISASI</h1>
        </div>

        <div class="table-container" style="max-width: 800px;">
            <form method="POST">
                <div class="form-group">
                    <label>NAMA ORGANISASI</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $row['nama_organisasi']; ?>" required>
                </div>
                <div class="form-group">
                    <label>DESKRIPSI SEJARAH</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required><?php echo $row['deskripsi']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>VISI</label>
                    <input type="text" name="visi" class="form-control" value="<?php echo $row['visi']; ?>" required>
                </div>
                <div class="form-group">
                    <label>MISI</label>
                    <textarea name="misi" class="form-control" rows="5" required><?php echo $row['misi']; ?></textarea>
                </div>
                <div class="form-group">
                    <label>ALAMAT KANTOR</label>
                    <input type="text" name="alamat" class="form-control" value="<?php echo $row['alamat']; ?>">
                </div>
                <div class="form-group">
                    <label>WHATSAPP ADMIN</label>
                    <input type="text" name="kontak" class="form-control" value="<?php echo $row['kontak']; ?>">
                </div>
                <div class="form-group">
                    <label>EMAIL RESMI</label>
                    <input type="email" name="email" class="form-control" value="<?php echo $row['media_sosial']; ?>">
                </div>
                <button type="submit" name="update" class="btn-primary">SIMPAN PERUBAHAN</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>