<?php
include '../config/database.php';
include '../includes/header.php';

$query = mysqli_query($conn, "SELECT * FROM profil LIMIT 1");
$profil = mysqli_fetch_assoc($query);
?>

<div class="container mt-5">
    <h1><?php echo $profil['nama_organisasi']; ?></h1>

    <p><?php echo $profil['deskripsi']; ?></p>
</div>

<?php
include '../includes/footer.php';
?>