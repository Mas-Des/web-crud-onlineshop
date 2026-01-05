<?php
session_start();

$product_id = (int) $_POST['product_id'];
$qty = (int) $_POST['qty'];

// reset session
unset($_SESSION['checkout']);
unset($_SESSION['buy_now']);

// simpan ke buy_now (BUKAN checkout)
$_SESSION['buy_now'][$product_id] = $qty;

header("Location: ../checkout.php");
exit;
