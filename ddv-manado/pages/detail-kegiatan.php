<?php 
include '../config/db.php';
include '../includes/header.php'; 

// Cek apakah ada parameter ID kegiatan di URL
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = mysqli_query($conn, "SELECT * FROM kegiatan WHERE id_kegiatan = '$id'");
    $kegiatan = mysqli_fetch_assoc($query);
    
    // Jika data tidak ditemukan, kembalikan ke daftar kegiatan
    if (!$kegiatan) {
        header("Location: kegiatan.php");
        exit;
    }
} else {
    header("Location: kegiatan.php");
    exit;
}
?>

<div style="padding: 60px 10%; max-width: 1000px; margin: auto;">
    <!-- Tombol Navigasi Kembali -->
    <a href="kegiatan.php" style="color: #28a745; text-decoration: none; font-weight: bold; font-size: 14px; display: inline-block; margin-bottom: 25px;">&larr; Kembali ke Daftar Kegiatan</a>
    
    <h1 style="color: #28a745; font-size: 34px; font-weight: 800; margin-bottom: 10px;"><?php echo $kegiatan['nama_kegiatan']; ?></h1>
    <p style="color: #64748b; font-size: 14px; margin-bottom: 30px;">
        📅 <b><?php echo date('d F Y', strtotime($kegiatan['tanggal_kegiatan'])); ?></b> | 📍 <b><?php echo $kegiatan['lokasi']; ?></b>
    </p>

    <!-- Visual Foto Utama Kegiatan -->
    <?php 
    $foto_path = "../assets/uploads/kegiatan/" . $kegiatan['foto_kegiatan'];
    if (file_exists($foto_path) && !empty($kegiatan['foto_kegiatan']) && $kegiatan['foto_kegiatan'] != 'default.jpg') { 
    ?>
        <img src="<?php echo $foto_path; ?>" style="width: 100%; height: auto; max-height: 480px; object-fit: cover; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 40px;">
    <?php } else { ?>
        <div style="width: 100%; height: 350px; background: #eaeaea; border-radius: 20px; display: flex; justify-content: center; align-items: center; color: #888; font-weight: 600; margin-bottom: 40px;">
            🖼️ Foto Dokumentasi Menyusul
        </div>
    <?php } ?>

    <!-- Teks Cerita/Rincian Lengkap Kegiatan -->
    <div style="font-size: 16px; color: #4a5568; line-height: 1.8; text-align: justify; white-space: pre-line;">
        <?php echo $kegiatan['deskripsi']; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>