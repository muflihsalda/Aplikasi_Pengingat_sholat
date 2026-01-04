<?php
include '../config/koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM jadwalsholat WHERE id_jadwal='$id'");

header("Location: index.php");
