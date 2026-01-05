<?php
include "includes/header.php";
include "config/database.php";

if (!empty($_SESSION['buy_now'])) {

    $checkoutItems = $_SESSION['buy_now'];
    $checkoutMode  = 'buy_now';

} elseif (!empty($_SESSION['checkout'])) {

    $checkoutItems = $_SESSION['checkout'];
    $checkoutMode  = 'cart';

} else {
    echo "<div class='container mt-4 text-danger'>Tidak ada produk yang dipilih.</div>";
    exit;
}

$total = 0;

// URL tombol kembali
$backUrl = ($checkoutMode === 'cart') ? 'cart.php' : 'index.php';
?>

<div class="container mt-4">
<h3>Checkout</h3>

<a href="<?= $backUrl ?>" class="btn btn-outline-secondary mb-3">← Kembali</a>

<table class="table table-bordered">
<tr>
    <th>Produk</th>
    <th>Jumlah</th>
    <th>Subtotal</th>
</tr>

<?php foreach ($checkoutItems as $id => $qty):
$p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
$subtotal = $p['price'] * $qty;
$total += $subtotal;
?>
<tr>
    <td class="text-center">

        <?php if ($checkoutMode === 'buy_now'): ?>
            <a href="process/update_buy_now_qty.php?id=<?= $id ?>&act=min"class="btn btn-sm btn-danger">-</a>
                <span class="mx-2"><?= $qty ?></span>
            <a href="process/update_buy_now_qty.php?id=<?= $id ?>&act=plus"class="btn btn-sm btn-success">+</a>
            <?php else: ?>
            <?= $qty ?>
        <?php endif; ?>
    </td>
</tr>

<?php endforeach; ?>

<tr>
    <th colspan="2">Total</th>
    <th>Rp <?= number_format($total); ?></th>
</tr>
</table>

<input type="hidden" id="checkoutMode" value="<?= $checkoutMode ?>">

<button type="button" id="pay-button" class="btn btn-primary mt-3">
    Bayar Sekarang
</button>

<!-- MIDTRANS SNAP -->
<script 
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="Mid-client-server-key_">
</script>

<!-- JS PAYMENT -->
<script src="assets/js/payment.js"></script>
