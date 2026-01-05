<?php
session_start();

// INISIALISASI CART (WAJIB)
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$count = array_sum($_SESSION['cart']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Web Penjualan Komputer</title>

    <!-- CSS UTAMA (WAJIB ABSOLUTE PATH) -->
    <!--<link rel="stylesheet" href="/toko_komputer/assets/css/style.css">-->

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/toko_komputer/assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4 sticky-top">
    <div class="container-fluid d-flex align-items-center">

        <!-- KIRI: LOGO -->
        <a class="navbar-brand fw-bold">
            🖥️ KOMPUTER SHOP
        </a>

        <!-- TENGAH: MENU -->
        <ul class="navbar-nav flex-row mx-auto gap-4 nav-center">
            <li class="nav-item">
                <a class="nav-link text-white" href="/toko_komputer/index.php#home">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="/toko_komputer/index.php#products">
                    Computer Equipment Store
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="/toko_komputer/daftar_kursus.php">
                    Training Courses
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="https://wa.me/6287853853784?text=">
                    Contact Us
                </a>
            </li>
        </ul>

        <!-- KANAN: KERANJANG -->
        <a href="/toko_komputer/cart.php" class="btn btn-outline-light">
            🛒 Keranjang (<?= $count ?>)
        </a>

    </div>
</nav>
