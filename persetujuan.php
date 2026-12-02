<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
}

// Proses setujui / tolak
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];
    if ($aksi == 'setujui') {
        mysqli_query($koneksi, "UPDATE peminjaman SET status='disetujui' WHERE id='$id'");
    } else if ($aksi == 'tolak') {
        mysqli_query($koneksi, "UPDATE peminjaman SET status='ditolak' WHERE id='$id'");
    }
    header("Location: persetujuan.php");
}

$query = mysqli_query($koneksi, "SELECT peminjaman.*, users.nama, ruangan.nama_ruangan FROM peminjaman JOIN users ON peminjaman.id_user = users.id JOIN ruangan ON peminjaman.id_ruangan = ruangan.id ORDER BY peminjaman.id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Persetujuan Admin</title>
</head>
<body>
    <h2>Halaman Persetujuan Admin - Halo, <?php echo $_SESSION['nama']; ?></h2>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nama</th>
            <th>Ruangan</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Keperluan</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php while($d = mysqli_fetch_array($query)) { ?>
        <tr>
            <td><?php echo $d['nama']; ?></td>
            <td><?php echo $d['nama_ruangan']; ?></td>
            <td><?php echo $d['tanggal']; ?></td>
            <td><?php echo $d['jam_mulai']; ?> - <?php echo $d['jam_selesai']; ?></td>
            <td><?php echo $d['keperluan']; ?></td>
            <td><?php echo $d['status']; ?></td>
            <td>
                <?php if($d['status'] == 'pending') { ?>
                    <a href="?aksi=setujui&id=<?php echo $d['id']; ?>">Setujui</a> |
                    <a href="?aksi=tolak&id=<?php echo $d['id']; ?>">Tolak</a>
                <?php } else { echo "-"; } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
