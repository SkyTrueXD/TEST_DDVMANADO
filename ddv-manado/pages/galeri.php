<?php 
include '../config/db.php';
include '../includes/header.php'; // Ganti nav manual dengan include utama!
?>

<div class="public-kegiatan-container">
    <h1 style="color: #28a745; font-size: 32px; font-weight: 800; border-left: 5px solid #28a745; padding-left: 15px; margin-bottom: 40px;">Galeri Kegiatan DDVolunteer Manado</h1>
    
    <div class="kegiatan-grid-pro">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id_galeri DESC");
        
        if (mysqli_num_rows($query) > 0) {
            while($g = mysqli_fetch_assoc($query)) {
                $foto_path = "../assets/uploads/galeri/" . $g['file_media'];
                $display_foto = (file_exists($foto_path) && !empty($g['file_media'])) ? $foto_path : "";
        ?>
        <div class="kegiatan-card-pro">
            <?php if($display_foto) { ?>
                <img src="<?php echo $display_foto; ?>" alt="<?php echo $g['judul_galeri']; ?>">
            <?php } else { ?>
                <div style="width: 100%; height: 220px; background: #eaeaea; display: flex; justify-content: center; align-items: center; color: #888; font-weight: 600;">
                    🖼️ Foto Dokumentasi
                </div>
            <?php } ?>
            <div class="kegiatan-card-body">
                <h3><?php echo $g['judul_galeri']; ?></h3>
                <p>📅 <b><?php echo date('d F Y', strtotime($g['tanggal_upload'])); ?></b></p>
            </div>
        </div>
        <?php 
            }
        } else { 
            // Data dummy figma jika database kosong
        ?>
        <div class="kegiatan-card-pro">
            <div style="width: 100%; height: 220px; background: #eaeaea; display: flex; justify-content: center; align-items: center; color: #888; font-weight: 600;">🖼️ Sehari Bareng Yatim</div>
            <div class="kegiatan-card-body">
                <h3>Sehari Bareng Yatim</h3>
                <p>📅 <b>14 Maret 2026</b></p>
            </div>
        </div>
        <div class="kegiatan-card-pro">
            <div style="width: 100%; height: 220px; background: #eaeaea; display: flex; justify-content: center; align-items: center; color: #888; font-weight: 600;">🖼️ REMEMBER</div>
            <div class="kegiatan-card-body">
                <h3>REMEMBER</h3>
                <p>📅 <b>08 Maret 2026</b></p>
            </div>
        </div>
        <div class="kegiatan-card-pro">
            <div style="width: 100%; height: 220px; background: #eaeaea; display: flex; justify-content: center; align-items: center; color: #888; font-weight: 600;">🖼️ Sineklopedia</div>
            <div class="kegiatan-card-body">
                <h3>Sineklopedia</h3>
                <p>📅 <b>07 Februari 2026</b></p>
            </div>
        </div>
        <?php } ?>
    </div>
</div>
</body>
</html>