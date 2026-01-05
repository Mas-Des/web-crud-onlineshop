<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['admin'])) exit;

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM pendaftaran_kursus WHERE id=$id");

header("Location: ../admin/peserta.php");
