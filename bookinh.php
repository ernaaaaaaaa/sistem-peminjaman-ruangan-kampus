<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
}

if (isset($_POST['pinjam'])) {
    $id_user = $_SESSION['id_user'];
    $id_ruangan = $_POST['id_ruangan'];
    $tanggal = $_POST['tanggal'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $keperluan = $_POST['keperluan'];

    $query = "INSERT INTO peminjaman (id_user, id_ruangan, tanggal, jam_mulai, jam_selesai, keperluan, status) VALUES ('$id_user', '$id_ruangan', '$tanggal', '$jam_mulai', '$jam_selesai', '$keperluan', 'pending')";

    if (mysqli_query($koneksi, $query)) {
        echo "Pengajuan berhasil dikirim! <a href='riwayat.php'>Lihat Riwayat</a>";
    } else {
        echo "Gagal: " . mysqli_error($koneksi);
    }
}

$ruangan = mysqli_query($koneksi, "SELECT * FROM ruangan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pinjam Ruangan</title>
</head>
<body>
    <h2>Halo, <?php echo $_SESSION['nama']; ?> - Pinjam Ruangan</h2>
    <form method="POST">
        Pilih Ruangan: <br>
        <select name="id_ruangan" required>
            <?php while($r = mysqli_fetch_array($ruangan)) { ?>
                <option value="<?php echo $r['id']; ?>"><?php echo $r['nama_ruangan']; ?> - Kapasitas <?php echo $r['kapasitas']; ?></option>
            <?php } ?>
        </select><br><br>

        Tanggal: <br><input type="date" name="tanggal" required><br><br>
        Jam Mulai: <br><input type="time" name="jam_mulai" required><br><br>
        Jam Selesai: <br><input type="time" name="jam_selesai" required><br><br>
        Keperluan: <br><textarea name="keperluan" required></textarea><br><br>

        <button type="submit" name="pinjam">Ajukan Pinjaman</button>
    </form>
    <br>
    <a href="riwayat.php">Lihat Riwayat Pinjaman</a>
</body>
</html>
