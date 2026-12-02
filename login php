<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email' AND password='$password'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $_SESSION['id_user'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if ($data['role'] == 'admin') {
            header("Location: persetujuan.php");
        } else {
            header("Location: booking.php");
        }
    } else {
        echo "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>Login</h2>
    <form method="POST">
        Email: <br><input type="email" name="email" required><br><br>
        Password: <br><input type="password" name="password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <br>
    <a href="register.php">Belum punya akun? Daftar</a>
</body>
</html>
