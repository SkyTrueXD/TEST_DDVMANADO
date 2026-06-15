<?php
// SISTEM OTOMATIS DETEKSI LOKASI FILE (Mencegah Error 404 & Link Patah)
$prefix = "";
if (strpos($_SERVER['PHP_SELF'], '/pages/') !== false) {
    $prefix = "../"; // Jika file ada di dalam folder pages, naik 1 tingkat
}

// Deteksi otomatis halaman mana yang sedang aktif
$current_page = basename($_SERVER['PHP_SELF']);
$active = "";
if ($current_page == 'index.php') $active = 'beranda';
elseif ($current_page == 'tentang.php') $active = 'tentang';
elseif ($current_page == 'kegiatan.php') $active = 'kegiatan';
elseif ($current_page == 'galeri.php') $active = 'galeri';
elseif ($current_page == 'kontak.php') $active = 'kontak';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DDVolunteer Manado</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Path CSS dinamis mengikuti lokasi file -->
    <link rel="stylesheet" href="<?php echo $prefix; ?>assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="<?php echo $prefix; ?>index.php" class="logo">DDVolunteer</a>
        <ul class="nav-links">
            <!-- Kelas 'active' akan otomatis terpasang pada halaman yang sedang dibuka -->
            <li><a href="<?php echo $prefix; ?>index.php" class="<?php echo ($active == 'beranda') ? 'active' : ''; ?>">Beranda</a></li>
            <li><a href="<?php echo $prefix; ?>pages/tentang.php" class="<?php echo ($active == 'tentang') ? 'active' : ''; ?>">Tentang kami</a></li>
            <li><a href="<?php echo $prefix; ?>pages/kegiatan.php" class="<?php echo ($active == 'kegiatan') ? 'active' : ''; ?>">Informasi kegiatan</a></li>
            <li><a href="<?php echo $prefix; ?>pages/galeri.php" class="<?php echo ($active == 'galeri') ? 'active' : ''; ?>">Galeri kegiatan</a></li>
            <li><a href="<?php echo $prefix; ?>pages/kontak.php" class="<?php echo ($active == 'kontak') ? 'active' : ''; ?>">Kontak organisasi</a></li>
        </ul>
        <a href="javascript:void(0)" onclick="bukaModal()" class="btn-daftar-nav">Daftar</a>
    </div>
</nav>

<!-- STRUKTUR MODAL/POP-UP -->
<div id="modalDaftar" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="tutupModal()">&times;</span>
        <h3>Pendaftaran Volunteer</h3>
        <ol>
            <li>Pendaftaran volunteer dilakukan melalui sistem resmi pusat Dompet Dhuafa Volunteer.</li>
            <li>Setelah berhasil mendaftar, silakan hubungi admin DDV Manado untuk proses verifikasi dan pendataan volunteer lokal.</li>
            <li>Untuk menjadi volunteer aktif DDV Manado dan memperoleh ID relawan lokal, volunteer diwajibkan mengikuti minimal 1 kegiatan volunteer yang diselenggarakan oleh DDV Manado.</li>
            <li>Setelah memenuhi ketentuan tersebut, admin akan melakukan proses pendataan lanjutan sesuai kebijakan organisasi.</li>
        </ol>
        <a href="https://dashboard.volunteer.dompetdhuafa.org/dashboard/register" target="_blank" class="btn-lanjut">Daftar &rarr;</a>
    </div>
</div>

<script>
function bukaModal() {
    document.getElementById("modalDaftar").style.display = "block";
    document.body.style.overflow = "hidden"; // Mematikan scroll
}
function tutupModal() {
    document.getElementById("modalDaftar").style.display = "none";
    document.body.style.overflow = "auto"; // Mengembalikan scroll
}
window.onclick = function(event) {
    let modal = document.getElementById("modalDaftar");
    if (event.target == modal) {
        modal.style.display = "none";
        document.body.style.overflow = "auto";
    }
}
</script>