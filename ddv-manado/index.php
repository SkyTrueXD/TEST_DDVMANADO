<?php 
include 'config/db.php';
include 'includes/header.php'; 
?>

<!-- HERO -->
<header class="hero">
    <h1>Dompet Dhuafa Volunteer <br> Manado</h1>
</header>

<!-- INFORMASI KEGIATAN -->
<section class="section-green">
    <div class="section-header">
        <h2>Informasi Kegiatan</h2>
        <a href="#" class="btn-putih">Lihat Selengkapnya</a>
    </div>

    <div class="kegiatan-grid">
    <?php
    $query = mysqli_query($conn, "SELECT * FROM kegiatan ORDER BY id_kegiatan DESC LIMIT 3");
    while($k = mysqli_fetch_assoc($query)) {
    ?>
    <!-- Jadikan Kartu bisa diklik menuju halaman rincian -->
    <a href="pages/detail-kegiatan.php?id=<?php echo $k['id_kegiatan']; ?>" style="text-decoration: none; color: inherit;">
        <div class="card-kegiatan">
            <img src="assets/uploads/kegiatan/<?php echo $k['foto_kegiatan']; ?>" alt="">
            <div class="card-body">
                <h3><?php echo $k['nama_kegiatan']; ?></h3>
                <p>📅 <?php echo $k['tanggal_kegiatan']; ?></p>
                <p>📍 <?php echo $k['lokasi']; ?></p>
            </div>
        </div>
    </a>
    <?php } ?>
</div>
</section>

<!-- CTA SECTION FIGMA LOOK (DENGAN 2 TOMBOL PIL KONSISTEN) -->
<section class="cta-container">
    <div class="cta-card-figma">
        <h2>Mulai Perjalanan Kepedulian Bersama <br> Dompet Dhuafa Volunteer</h2>
        <div class="cta-button-group">
            <!-- Pendaftaran memicu Pop-up Modal -->
            <a href="javascript:void(0)" onclick="bukaModal()" class="btn-figma-pill">Pendaftaran &rarr;</a>
            <!-- Hubungi Kami mengarah ke Kontak -->
            <a href="pages/kontak.php" class="btn-figma-pill-outline">Hubungi Kami &rarr;</a>
        </div>
    </div>
</section>
