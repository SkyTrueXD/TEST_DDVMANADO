<?php
// Deteksi kedalaman folder untuk menyesuaikan path link dinamis
$prefix_footer = "";
if (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) {
    $prefix_footer = "../";
}
?>
<footer class="footer" style="background: white; padding: 60px 10%; border-top: 1.5px solid #eaeaea; font-family: 'Poppins', sans-serif;">
    <div style="display: grid; grid-template-columns: 2fr 1fr 1.5fr; gap: 40px; max-width: 1200px; margin: auto;">
        
        <!-- Kolom Kiri: Logo & Slogan Sesuai Figma Halaman 2 -->
        <div class="footer-info">
            <h3 style="color: #28a745; font-size: 24px; font-weight: 800; margin-bottom: 15px;">DDVolunteer</h3>
            <p style="color: #64748b; font-size: 13px; line-height: 1.6; max-width: 320px; font-style: italic;">
                "Setiap aksi yang kita berikan adalah kesempatan untuk tumbuh dan memahami arti kepedulian yang sebenarnya."
            </p>
        </div>

        <!-- Kolom Tengah: Link Menu Dinamis -->
        <div>
            <h4 style="font-weight: 700; font-size: 15px; margin-bottom: 15px; color: #333;">Link</h4>
            <ul style="list-style: none; padding: 0; line-height: 2;">
                <li><a href="<?php echo $prefix_footer; ?>index.php" style="color: #64748b; text-decoration: none; font-size: 13px;">Beranda</a></li>
                <li><a href="<?php echo $prefix_footer; ?>pages/tentang.php" style="color: #64748b; text-decoration: none; font-size: 13px;">Tentang kami</a></li>
                <li><a href="<?php echo $prefix_footer; ?>pages/kegiatan.php" style="color: #64748b; text-decoration: none; font-size: 13px;">Informasi kegiatan</a></li>
                <li><a href="<?php echo $prefix_footer; ?>pages/galeri.php" style="color: #64748b; text-decoration: none; font-size: 13px;">Galeri kegiatan</a></li>
                <li><a href="<?php echo $prefix_footer; ?>pages/kontak.php" style="color: #64748b; text-decoration: none; font-size: 13px;">Kontak organisasi</a></li>
            </ul>
        </div>

        <!-- Kolom Kanan: Box Kontak Ber-border Hijau Sesuai Figma Halaman 2 -->
        <div style="border: 1.5px solid #28a745; padding: 25px; border-radius: 15px; background: #fdfdfd; max-width: 350px; height: fit-content;">
            <h4 style="font-weight: 700; font-size: 14px; margin-bottom: 10px; color: #28a745;">Hubungi Kami</h4>
            <p style="font-size: 12px; color: #64748b; line-height: 1.5; margin-bottom: 10px;">
                Jl.Singkil Dua, Kec. Singkil, Kota Manado, Sulawesi Utara
            </p>
            <p style="font-size: 12px; color: #333; font-weight: 600;">
                089601070465 (admin)
            </p>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 40px; padding-top: 20px; border-top: 1px solid #f1f5f9; font-size: 11px; color: #94a3b8;">
        &copy; 2026 DDVolunteer Manado. All Rights Reserved.
    </div>
</footer>
</body>
</html>