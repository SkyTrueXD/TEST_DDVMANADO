<?php
include 'config/db.php';
session_start();

if (isset($_POST['login'])) {
    $user_input = $_POST['username'];
    $pass_input = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM admin WHERE nama_admin = '$user_input'");
    $data_db = mysqli_fetch_assoc($result);

    if ($data_db) {
        if ($pass_input == $data_db['password']) {
            $_SESSION['admin_id'] = $data_db['id_admin'];
            $_SESSION['nama'] = $data_db['nama_admin'];
            header("Location: admin/dashboard.php");
            exit;
        } else {
            $error = "PASSWORD SALAH! Di DB: " . $data_db['password'] . " | Kamu ketik: " . $pass_input;
        }
    } else {
        $error = "USERNAME TIDAK KETEMU! Cek tabel admin kamu.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Fix</title>
    <style>
        body { font-family: Arial; background: #28a745; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .box { background: white; padding: 30px; border-radius: 8px; width: 300px; text-align: center; }
        .err { color: red; background: #ffcccc; padding: 10px; margin-bottom: 10px; border: 1px solid red; font-size: 12px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>LOGIN ADMIN</h2>
        <?php if(isset($error)) echo "<div class='err'>$error</div>"; ?>
        <form method="POST">
            <input type="text" name="username" placeholder="User" required style="width:100%; margin-bottom:10px; padding:8px;">
            <input type="password" name="password" placeholder="Pass" required style="width:100%; margin-bottom:10px; padding:8px;">
            <button type="submit" name="login" style="width:100%; padding:10px; background:#333; color:white; cursor:pointer;">MASUK SEKARANG</button>
        </form>
    </div>
</body>
</html>