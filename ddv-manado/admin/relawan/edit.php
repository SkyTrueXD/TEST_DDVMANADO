<?php
include '../../config/db.php';
include '../../includes/auth.php';

// Ambil ID relawan yang akan diedit dari URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM relawan WHERE id_relawan = '$id'");
    $row = mysqli_fetch_assoc($query);
    
    if (!$row) {
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}

// Proses Update Data
if (isset($_POST['update'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk     = $_POST['jk'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telp   = mysqli_real_escape_string($conn, $_POST['telp']);
    $id_ddv = mysqli_real_escape_string($conn, $_POST['id_ddv']);

    $update = mysqli_query($conn, "UPDATE relawan SET 
                nama_lengkap = '$nama',
                jenis_kelamin = '$jk',
                alamat = '$alamat',
                no_telepon = '$telp',
                id_ddv = '$id_ddv'
                WHERE id_relawan = '$id'");
                
    if ($update) {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Relawan - DDVolunteer Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <div class="sidebar-logo">DDVolunteer</div>
        <nav>
            <a href="../dashboard.php">📊 Dashboard</a>
            <a href="index.php" class="active">👥 Relawan</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Edit Data Relawan</h1>
        </div>

        <div class="table-container" style="max-width: 600px;">
            <form method="POST">
                <div class="form-group">
                    <label>NAMA RELAWAN</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo $row['nama_lengkap']; ?>" required>
                </div>
                <div class="form-group">
                    <label>JENIS KELAMIN</label>
                    <select name="jk" class="form-control">
                        <option value="LAKI-LAKI" <?php echo ($row['jenis_kelamin'] == 'LAKI-LAKI') ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="PEREMPUAN" <?php echo ($row['jenis_kelamin'] == 'PEREMPUAN') ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>ALAMAT</label>
                    <input type="text" name="alamat" class="form-control" value="<?php echo $row['alamat']; ?>">
                </div>
                <div class="form-group">
                    <label>NO TELEPON</label>
                    <input type="text" name="telp" class="form-control" value="<?php echo $row['no_telepon']; ?>">
                </div>
                <div class="form-group">
                    <label>ID DDV</label>
                    <input type="text" name="id_ddv" class="form-control" value="<?php echo $row['id_ddv']; ?>">
                </div>
                <button type="submit" name="update" class="btn-primary">SIMPAN PERUBAHAN</button>
                <a href="index.php" style="display:block; text-align:center; margin-top:15px; color:#666; text-decoration:none;">Batal</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>