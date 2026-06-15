<?php
include '../../config/db.php';
include '../../includes/auth.php';

$query = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id_galeri DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Galeri - DDVolunteer Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <!-- Logo Diperbaiki menjadi DDVolunteer -->
        <div class="sidebar-logo" style="font-size: 20px; font-weight: 800; color: #28a745; margin-bottom: 40px; text-align: center;">DDVolunteer</div>
        <div style="font-size: 11px; font-weight: 800; color: #a0aec0; letter-spacing: 1px; margin: 15px 0 10px 15px; text-transform: uppercase;">MANAJEMEN</div>
        <nav>
            <a href="../dashboard.php">📊 Dashboard</a>
            <a href="../relawan/index.php">👥 Relawan</a>
            <a href="../kegiatan/index.php">🤝 Kegiatan</a>
            <a href="index.php" class="active">🖼️ Galeri</a>
            <a href="../profil/index.php">🏢 Profil Organisasi</a> <!-- Menu Profil Ditambahkan -->
        </nav>
        <a href="../../logout.php" style="color: red; text-decoration: none; font-weight: bold; text-align: center; margin-top: auto; padding-top: 15px; border-top: 1.5px solid #eaeaea;">Keluar</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>GALERI</h1>
            <a href="tambah.php" class="btn-primary" style="text-decoration:none;">+ Tambah Foto Galeri</a>
        </div>

        <div class="stats-grid">
            <?php while($row = mysqli_fetch_assoc($query)) { ?>
            <div class="stat-card" style="flex-direction: column; align-items: flex-start; gap: 10px;">
                <img src="../../assets/uploads/galeri/<?php echo $row['file_media']; ?>" style="width:100%; height:150px; object-fit:cover; border-radius:10px;">
                <div class="stat-info">
                    <span style="font-size:12px;"><?php echo $row['tanggal_upload']; ?></span>
                    <h3 style="margin:5px 0; font-size:16px;"><?php echo $row['judul_galeri']; ?></h3>
                    <a href="hapus.php?id=<?php echo $row['id_galeri']; ?>" style="color:red; font-size:12px; text-decoration:none;" onclick="return confirm('Hapus foto ini?')">Hapus Dokumentasi</a>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>
</body>
</html>