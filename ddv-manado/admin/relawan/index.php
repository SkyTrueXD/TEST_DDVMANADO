<?php
include '../../config/db.php';
include '../../includes/auth.php';

$query = mysqli_query($conn, "SELECT * FROM relawan ORDER BY id_relawan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Relawan - DDVolunteer Admin</title>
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
            <a href="index.php" class="active">👥 Relawan</a>
            <a href="../kegiatan/index.php">🤝 Kegiatan</a>
            <a href="../galeri/index.php">🖼️ Galeri</a>
            <a href="../profil/index.php">🏢 Profil Organisasi</a> <!-- Menu Profil Ditambahkan -->
        </nav>
        <a href="../../logout.php" style="color: red; text-decoration: none; font-weight: bold; text-align: center; margin-top: auto; padding-top: 15px; border-top: 1.5px solid #eaeaea;">Keluar</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>RELAWAN</h1>
            <a href="tambah.php" class="btn-primary" style="text-decoration:none;">+ Tambah Relawan</a>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Nama Relawan</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th>ID DDV</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr>
                        <td><b><?php echo $row['nama_lengkap']; ?></b></td>
                        <td><?php echo $row['jenis_kelamin']; ?></td>
                        <td><?php echo $row['alamat']; ?></td>
                        <td><?php echo $row['no_telepon']; ?></td>
                        <td><span class="badge bg-success-light"><?php echo $row['id_ddv']; ?></span></td>
                        <td>
                            <td>
                                <a href="edit.php?id=<?php echo $row['id_relawan']; ?>" style="text-decoration:none; margin-right:10px;">📝</a>
                                <a href="hapus.php?id=<?php echo $row['id_relawan']; ?>" style="color:red; text-decoration:none;" onclick="return confirm('Yakin hapus?')">🗑️</a>
                            </td>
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