<?php 
include '../config/db.php';
include '../includes/header.php'; // Menggunakan navigasi utama
?>

<div class="public-kegiatan-container">
    <h1 style="color: #28a745; font-size: 32px; font-weight: 800; border-left: 5px solid #28a745; padding-left: 15px;">Daftar Kegiatan DDVolunteer Manado</h1>
    
    <div class="kegiatan-grid-pro">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY tanggal_kegiatan DESC");
        while($k = mysqli_fetch_assoc($query)) {
            $foto_path = "../assets/uploads/kegiatan/" . $k['foto_kegiatan'];
            $display_foto = (file_exists($foto_path) && !empty($k['foto_kegiatan']) && $k['foto_kegiatan'] != 'default.jpg') ? $foto_path : "";
        ?>
        
        <!-- Kartu Kegiatan Publik (Bisa diklik ke Halaman Detail) -->
        <a href="detail-kegiatan.php?id=<?php echo $k['id_kegiatan']; ?>" style="text-decoration: none; color: inherit;">
            <div class="kegiatan-card-pro">
                <?php if($display_foto) { ?>
                    <img src="<?php echo $display_foto; ?>" alt="<?php echo $k['nama_kegiatan']; ?>">
                <?php } else { ?>
                    <div style="width: 100%; height: 220px; background: #eaeaea; display: flex; justify-content: center; align-items: center; color: #888; font-weight: 600;">
                        🖼️ Foto Menyusul
                    </div>
                <?php } ?>
                
                <div class="kegiatan-card-body">
                    <h3><?php echo $k['nama_kegiatan']; ?></h3>
                    <p>📅 <b><?php echo date('d F Y', strtotime($k['tanggal_kegiatan'])); ?></b></p>
                    <p>📍 <?php echo $k['lokasi']; ?></p>
                    <p style="font-size: 13px; color: #666; margin-top: 10px; line-height: 1.5; text-align: justify;">
                        <?php echo substr($k['deskripsi'], 0, 150) . '...'; ?>
                    </p>
                </div>
            </div>
        </a>
        
        <?php } // PENUTUP BRACE BARIS 12 ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>