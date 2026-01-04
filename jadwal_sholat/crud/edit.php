<?php
include '../config/koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM jadwalsholat WHERE id_jadwal='$id'")
);


if (isset($_POST['update'])) {
    mysqli_query($koneksi, "
        UPDATE jadwalsholat SET
            tanggal='$_POST[tanggal]',
            subuh='$_POST[subuh]',
            dzuhur='$_POST[dzuhur]',
            ashar='$_POST[ashar]',
            magrib='$_POST[magrib]',
            isya='$_POST[isya]'
        WHERE id='$id'
    ");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal Sholat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h2>Edit Jadwal Sholat</h2>

    <form method="post">
        <input type="date" name="tanggal" value="<?= $data['tanggal']; ?>" required>
        <input type="time" name="subuh" value="<?= $data['subuh']; ?>" required>
        <input type="time" name="dzuhur" value="<?= $data['dzuhur']; ?>" required>
        <input type="time" name="ashar" value="<?= $data['ashar']; ?>" required>
        <input type="time" name="magrib" value="<?= $data['magrib']; ?>" required>
        <input type="time" name="isya" value="<?= $data['isya']; ?>" required>

        <button name="update">Update</button>
    </form>

    <br>
    <a href="index.php">← Kembali</a>
</div>

</body>
</html>
