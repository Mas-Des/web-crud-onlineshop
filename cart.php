<?php
include "config/database.php";
include "includes/header.php";
?>

<div class="container mt-4">
<h3>Keranjang Belanja</h3>

<a href="index.php" class="btn btn-outline-secondary mb-3">
    ← Kembali Belanja
</a>

<form action="process/select_checkout.php" method="POST">

<table class="table table-bordered">
<tr>
    <th class="text-center">
        <input type="checkbox" id="selectAll">
    </th>
    <th>Produk</th>
    <th>Jumlah</th>
    <th>Harga</th>
</tr>

<?php
if (!empty($_SESSION['cart'])):
    foreach ($_SESSION['cart'] as $id => $qty):
        $p = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
        if (!$p) continue;

        $subtotal = $p['price'] * $qty;
?>
<tr>
    <td class="text-center">

        <?php 
        $checked = isset($_SESSION['selected_items']) && in_array($id, $_SESSION['selected_items']);?>
        <input type="checkbox"
       name="checkout_items[]"
       value="<?= $id ?>"
       class="item-checkbox"
       <?= $checked ? 'checked' : '' ?>>
       
    </td>

    <td><?= $p['name']; ?></td>
    <td class="text-center">
        <a href="process/update_cart.php?id=<?= $id ?>&act=min" class="btn btn-sm btn-danger">-</a>
        <strong><?= $qty ?></strong>
        <a href="process/update_cart.php?id=<?= $id ?>&act=plus" class="btn btn-sm btn-success">+</a>
    </td>
    <td>Rp <?= number_format($subtotal); ?></td>
</tr>
<?php
    endforeach;
else:
?>
<tr>
    <td colspan="4" class="text-center text-danger">
        Keranjang masih kosong
    </td>
</tr>
<?php endif; ?>
</table>

<?php if (!empty($_SESSION['cart'])): ?>
<button type="submit" class="btn btn-success">
    Checkout Produk Terpilih
</button>
<?php endif; ?>

<?php include "includes/footer.php"; ?>

</form>
</div>
