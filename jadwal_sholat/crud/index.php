<?php
include '../config/koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM jadwalsholat ORDER BY tanggal DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jadwal Sholat</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<div class="container">
    <h2>Data Jadwal Sholat</h2>

    <a href="tambah.php" class="btn">+ Tambah Jadwal</a>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Subuh</th>
            <th>Dzuhur</th>
            <th>Ashar</th>
            <th>Magrib</th>
            <th>Isya</th>
            <th>Aksi</th>
        </tr>

        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $row['tanggal']; ?></td>
            <td><?= $row['subuh']; ?></td>
            <td><?= $row['dzuhur']; ?></td>
            <td><?= $row['ashar']; ?></td>
            <td><?= $row['magrib']; ?></td>
            <td><?= $row['isya']; ?></td>
           <td>
    <a href="edit.php?id=<?= $row['id_jadwal']; ?>" class="btn">Edit</a>
    <a href="hapus.php?id=<?= $row['id_jadwal']; ?>"
       class="btn btn-danger"
       onclick="return confirm('Hapus data?')">Hapus</a>
</td>

        </tr>
        <?php } ?>

    </table>
</div>

</body>
</html>
