<?php include "includes/header.php"; ?>

<div class="container mt-5 text-center">
    <h2>✅ Checkout Berhasil</h2>
    <p>Terima kasih telah berbelanja.</p>
    <p><strong>ID Pesanan:</strong> <?= $_GET['order_id']; ?></p>

    <a href="index.php" class="btn btn-primary mt-3">
        Kembali ke Beranda
    </a>
</div>
