<?php 
include '../config/db.php';
include '../includes/header.php'; 

// Ambil data kontak dinamis dari database
$query_profil = mysqli_query($conn, "SELECT * FROM profil WHERE id_profil = 1");
$profil = mysqli_fetch_assoc($query_profil);
?>

<div class="contact-container">
    <div>
        <h1 style="color: #28a745; margin-bottom: 30px; font-weight: 800; font-size: 32px;">Kontak Organisasi</h1>
        
        <div class="contact-card-pro">
            <div class="contact-item">
                <div class="contact-item-icon">📍</div>
                <div class="contact-item-text">
                    <h4>Alamat Lengkap</h4>
                    <!-- Alamat Dinamis -->
                    <p><?php echo $profil['alamat']; ?></p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-item-icon">📞</div>
                <div class="contact-item-text">
                    <h4>WhatsApp Resmi</h4>
                    <!-- Kontak Dinamis -->
                    <p><?php echo $profil['kontak']; ?> (Admin)</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-item-icon">✉️</div>
                <div class="contact-item-text">
                    <h4>Email Resmi</h4>
                    <!-- Email Dinamis -->
                    <p><?php echo $profil['media_sosial']; ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div style="margin-top: 75px;">
        <div style="width: 100%; height: 350px; background: #eaeaea; border-radius: 20px; display: flex; justify-content: center; align-items: center; color: #888; font-weight: 600; border: 1.5px dashed #ccc;">
            📍 Google Maps Placeholder
        </div>
    </div>
</div>
</body>
</html>