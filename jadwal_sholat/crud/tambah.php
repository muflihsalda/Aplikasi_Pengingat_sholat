<?php
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "
        INSERT INTO jadwalsholat (tanggal, subuh, dzuhur, ashar, magrib, isya)
        VALUES (
            '$_POST[tanggal]',
            '$_POST[subuh]',
            '$_POST[dzuhur]',
            '$_POST[ashar]',
            '$_POST[magrib]',
            '$_POST[isya]'
        )
    ");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jadwal Sholat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h2>Tambah Jadwal Sholat</h2>

    <form method="post">
        <input type="date" name="tanggal" required>
        <input type="time" name="subuh" required>
        <input type="time" name="dzuhur" required>
        <input type="time" name="ashar" required>
        <input type="time" name="magrib" required>
        <input type="time" name="isya" required>

        <button name="simpan">Simpan</button>
    </form>

    <br>
    <a href="index.php">← Kembali</a>
</div>

</body>
</html>
