<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password', 'mahasiswa')";
    if (mysqli_query($koneksi, $query)) {
        echo "Pendaftaran berhasil! <a href='login.php'>Login disini</a>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun</title>
</head>
<body>
    <h2>Daftar Akun Mahasiswa</h2>
    <form method="POST">
        Nama: <br><input type="text" name="nama" required><br><br>
        Email: <br><input type="email" name="email" required><br><br>
        Password: <br><input type="password" name="password" required><br><br>
        <button type="submit" name="daftar">Daftar</button>
    </form>
    <br>
    <a href="login.php">Sudah punya akun? Login</a>
</body>
</html>
