<?php
include "config/database.php";
include "includes/header.php";
include "about_section.php"; 

$result = mysqli_query($conn, "SELECT * FROM products");
?>

<div class="container mt-4" id="products">
    <div class="row">
        <?php while($p = mysqli_fetch_assoc($result)): ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <img src="assets/images/products/<?= $p['image']; ?>" class="card-img-top">
                <div class="card-body">
                    <h5><?= $p['name']; ?></h5>
                    <p class="price">Rp <?= number_format($p['price']); ?></p>
                    <a href="product.php?id=<?= $p['id']; ?>" class="btn btn-primary w-100">
                        Lihat Produk
                    </a>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php include "includes/footer.php"; ?>