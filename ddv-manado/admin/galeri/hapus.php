<?php
include '../../config/db.php';
include '../../includes/auth.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil nama file gambar galeri dari database
    $data = mysqli_query($conn, "SELECT file_media FROM galeri WHERE id_galeri = '$id'");
    $row = mysqli_fetch_assoc($data);
    
    // Hapus file fisik gambar dari folder uploads jika ada
    if($row['file_media'] && file_exists("../../assets/uploads/galeri/" . $row['file_media'])) {
        unlink("../../assets/uploads/galeri/" . $row['file_media']);
    }

    mysqli_query($conn, "DELETE FROM galeri WHERE id_galeri = '$id'");
    header("Location: index.php");
}
?>