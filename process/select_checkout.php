<?php
session_start();

if (empty($_POST['checkout_items'])) {
    header("Location: ../cart.php");
    exit;
}

// hapus buy now
unset($_SESSION['buy_now']);

$_SESSION['checkout'] = [];

foreach ($_POST['checkout_items'] as $id) {
    $_SESSION['checkout'][$id] = $_SESSION['cart'][$id];
}

header("Location: ../checkout.php");
exit;
