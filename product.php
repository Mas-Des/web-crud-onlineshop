<?php 
include "config/database.php";
include "includes/header.php";

$id = (int)$_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));

if (!$p) {
    echo "<div class='container mt-4 text-danger'>Produk tidak ditemukan</div>";
    exit;
}
?>

<div class="container mt-5">

    <a href="index.php" class="btn btn-secondary mb-3">← Kembali ke Produk</a>

    <div class="row">
        <div class="col-md-5">
            <img src="assets/images/products/<?= $p['image']; ?>" class="img-fluid">
        </div>
        <div class="col-md-7">
            <h2><?= $p['name']; ?></h2>
            <p><?= $p['description']; ?></p>
            <h4>Rp <?= number_format($p['price']); ?></h4>

            <a href="process/add_cart.php?id=<?= $p['id']; ?>" class="btn btn-success">
                ➕ Tambah ke Keranjang
            </a>

            <form action="process/buy_now.php" method="POST" class="d-inline">
                <input type="hidden" name="product_id" value="<?= $p['id']; ?>">
                <input type="hidden" name="qty" value="1">
                <button type="submit" class="btn btn-danger">
                    ⚡ Beli Sekarang
                </button>
            </form>

        </div>
    </div>

    <?php include "includes/footer.php"; ?>

</div>


