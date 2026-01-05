<?php
session_start();

// validasi parameter
if (!isset($_GET['id'], $_GET['act'])) {
    header("Location: ../cart.php");
    exit;
}

$id  = (int) $_GET['id'];
$act = $_GET['act'];

// pastikan cart ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// jika item tidak ada, kembali
if (!isset($_SESSION['cart'][$id])) {
    header("Location: ../cart.php");
    exit;
}

// aksi tambah / kurang
if ($act === 'plus') {
    $_SESSION['cart'][$id]++;
}

if ($act === 'min') {
    $_SESSION['cart'][$id]--;
    if ($_SESSION['cart'][$id] <= 0) {
        unset($_SESSION['cart'][$id]);
    }
}

// redirect WAJIB
header("Location: ../cart.php");
exit;
