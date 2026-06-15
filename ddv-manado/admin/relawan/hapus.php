<?php
include '../../config/db.php';
include '../../includes/auth.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM relawan WHERE id_relawan = '$id'");
    header("Location: index.php");
}
?>