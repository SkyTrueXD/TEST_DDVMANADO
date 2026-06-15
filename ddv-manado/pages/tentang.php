<?php 
include '../config/db.php';
include '../includes/header.php'; 

// Ambil data profil dinamis dari database (ID 1)
$query_profil = mysqli_query($conn, "SELECT * FROM profil WHERE id_profil = 1");
$profil = mysqli_fetch_assoc($query_profil);
?>

<div style="padding: 60px 10%; max-width: 1000px; margin: auto;">
    <h1 style="color: #28a745; margin-bottom: 25px; font-weight: 800;">Profil Organisasi</h1>
    
    <!-- Sejarah & Deskripsi Lengkap dengan Baris Baru Otomatis -->
    <div style="margin-bottom: 40px; text-align: justify; font-size: 15px; color: #4a5568; line-height: 1.8;">
        <?php echo nl2br($profil['deskripsi']); ?>
    </div>
    
    <h2 style="color: #28a745; margin-bottom: 15px; font-weight: 700;">Visi</h2>
    <p style="background: #e8f5e9; padding: 20px; border-left: 5px solid #28a745; margin-bottom: 40px; font-weight: 500; font-size: 16px; border-radius: 0 15px 15px 0;">
        "<?php echo $profil['visi']; ?>"
    </p>

    <h2 style="color: #28a745; margin-bottom: 15px; font-weight: 700;">Misi</h2>
    <div style="line-height: 1.8; text-align: justify; font-size: 15px; color: #4a5568;">
        <?php echo nl2br($profil['misi']); ?>
    </div>
</div>
</body>
</html>