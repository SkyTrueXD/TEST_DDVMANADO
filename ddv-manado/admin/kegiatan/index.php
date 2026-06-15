<?php
include '../../config/db.php';
include '../../includes/auth.php';

$query = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal_kegiatan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kegiatan - DDVolunteer Admin</title>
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
            <a href="index.php" class="active">🤝 Kegiatan</a>
            <a href="../galeri/index.php">🖼️ Galeri</a>
            <a href="../profil/index.php">🏢 Profil Organisasi</a> <!-- Menu Profil Ditambahkan -->
        </nav>
        <a href="../../logout.php" style="color: red; text-decoration: none; font-weight: bold; text-align: center; margin-top: auto; padding-top: 15px; border-top: 1.5px solid #eaeaea;">Keluar</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>KEGIATAN</h1>
            <a href="tambah.php" class="btn-primary" style="text-decoration:none;">+ Tambah Kegiatan</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td>
                            <?php if($row['foto_kegiatan'] && $row['foto_kegiatan'] != 'default.jpg' && file_exists("../../assets/uploads/kegiatan/" . $row['foto_kegiatan'])) { ?>
                                <img src="../../assets/uploads/kegiatan/<?php echo $row['foto_kegiatan']; ?>" width="100" style="border-radius:10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                            <?php } else { ?>
                                <div style="width:100px; height:60px; background:#eee; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:10px; color:#999;">No Photo</div>
                            <?php } ?>
                        </td>
                        <td><b><?php echo $row['nama_kegiatan']; ?></b></td>
                        <td><?php echo date('d M Y', strtotime($row['tanggal_kegiatan'])); ?></td>
                        <td><?php echo $row['lokasi']; ?></td>
                        <td>
                            <a href="hapus.php?id=<?php echo $row['id_kegiatan']; ?>" style="text-decoration:none;" onclick="return confirm('Hapus kegiatan ini?')">🗑️</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>