<?php
include '../../config/db.php';
include '../../includes/auth.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus file foto dari folder agar tidak menumpuk
    $data = mysqli_query($conn, "SELECT foto_kegiatan FROM kegiatan WHERE id_kegiatan = '$id'");
    $row = mysqli_fetch_assoc($data);
    if($row['foto_kegiatan']) {
        unlink("../../assets/uploads/kegiatan/" . $row['foto_kegiatan']);
    }

    mysqli_query($conn, "DELETE FROM kegiatan WHERE id_kegiatan = '$id'");
    header("Location: index.php");
}
?>