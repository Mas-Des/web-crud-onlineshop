<?php
include "../config/database.php";

$nama          = $_POST['nama'];
$email         = $_POST['email'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat        = $_POST['alamat'];
$no_hp         = $_POST['no_hp'];
$kursus        = $_POST['kursus'];

if (!$nama || !$email || !$jenis_kelamin || !$alamat || !$no_hp || !$kursus) {
    die("Data tidak lengkap");
}

mysqli_query($conn, "
    INSERT INTO pendaftaran_kursus 
    (nama, email, jenis_kelamin, alamat, no_hp, kursus)
    VALUES 
    ('$nama', '$email', '$jenis_kelamin', '$alamat', '$no_hp', '$kursus')
");

header("Location: ../daftar_sukses.php");
exit;
