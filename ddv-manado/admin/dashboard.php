<?php
include '../config/db.php';
include '../includes/auth.php';

// Menghitung data real dari database
$countRelawan = mysqli_num_rows(mysqli_query($conn, "SELECT id_relawan FROM relawan"));
$countKegiatan = mysqli_num_rows(mysqli_query($conn, "SELECT id_kegiatan FROM kegiatan"));
$countGaleri = mysqli_num_rows(mysqli_query($conn, "SELECT id_galeri FROM galeri"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>DDVolunteer Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <!-- Logo Diperbaiki menjadi DDVolunteer -->
        <div class="sidebar-logo" style="font-size: 20px; font-weight: 800; color: #28a745; margin-bottom: 40px; text-align: center;">DDVolunteer</div>
        <div style="font-size: 11px; font-weight: 800; color: #a0aec0; letter-spacing: 1px; margin: 15px 0 10px 15px; text-transform: uppercase;">MANAJEMEN</div>
        <nav>
            <a href="dashboard.php" class="active">📊 Dashboard</a>
            <a href="relawan/index.php">👥 Relawan</a>
            <a href="kegiatan/index.php">🤝 Kegiatan</a>
            <a href="galeri/index.php">🖼️ Galeri</a>
            <a href="profil/index.php">🏢 Profil Organisasi</a>
        </nav>
        <a href="../logout.php" style="color: red; text-decoration: none; font-weight: bold; text-align: center; margin-top: auto; padding-top: 15px; border-top: 1.5px solid #eaeaea;">Keluar</a>
    </div>

    <div class="main-content">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; border-bottom: 1.5px solid #eaeaea; padding-bottom: 20px;">
            <h1 style="margin:0; font-size: 30px; font-weight: 800;">DASHBOARD</h1>
            <div style="text-align: right; font-size: 13px;">
                <b>Nama Admin</b><br>
                <span style="color:#718096; font-size:11px;">namaadmin@gmail.com</span>
            </div>
        </div>
        <p style="color: #718096; margin-bottom: 30px; margin-top: -20px;">Selamat datang kembali, Admin!</p>

        <div class="stats-grid">
            <div class="stat-card">
                <div>
                    <h2><?php echo $countRelawan; ?></h2>
                    <span>Relawan</span>
                </div>
                <div style="font-size:30px">👥</div>
            </div>
            <div class="stat-card">
                <div>
                    <h2><?php echo $countKegiatan; ?></h2>
                    <span>Kegiatan</span>
                </div>
                <div style="font-size:30px">🤝</div>
            </div>
            <div class="stat-card">
                <div>
                    <h2><?php echo $countGaleri; ?></h2>
                    <span>Galeri</span>
                </div>
                <div style="font-size:30px">🖼️</div>
            </div>
            <div class="stat-card">
                <div>
                    <h2>2</h2>
                    <span>Admin</span>
                </div>
                <div style="font-size:30px">👤</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>