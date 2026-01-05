<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../admin/login.php");
    exit;
}

if (isset($_POST['update'])) {

    $id   = $_POST['id'];
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $jk   = $_POST['jenis_kelamin'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $kursus = $_POST['kursus'];

    mysqli_query($conn,
        "UPDATE pendaftaran_kursus SET
            nama='$nama',
            email='$email',
            jenis_kelamin='$jk',
            alamat='$alamat',
            no_hp='$no_hp',
            kursus='$kursus'
         WHERE id=$id"
    );

    header("Location: ../admin/peserta.php");
    exit;
}
