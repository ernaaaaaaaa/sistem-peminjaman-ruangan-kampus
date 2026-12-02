<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
}

$id_user = $_SESSION['id_user'];
$query = mysqli_query($koneksi, "SELECT peminjaman.*, ruangan.nama_ruangan FROM peminjaman JOIN ruangan ON peminjaman.id_ruangan = ruangan.id WHERE peminjaman.id_user='$id_user' ORDER BY peminjaman.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pinjaman</title>
</head>
<body>
    <h2>Riwayat Pinjaman - <?php echo $_SESSION['nama']; ?></h2>
    <a href="booking.php">Pinjam Lagi</a>
    <br><br>
    <table border="1" cellpadding="10">
        <tr>
            <th>Ruangan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Keperluan</th>
            <th>Status</th>
        </tr>
        <?php while($d = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?php echo $d['nama_ruangan']; ?></td>
            <td><?php echo $d['tanggal']; ?></td>
            <td><?php echo $d['jam_mulai']; ?> - <?php echo $d['jam_selesai']; ?></td>
            <td><?php echo $d['keperluan']; ?></td>
            <td><?php echo $d['status']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
