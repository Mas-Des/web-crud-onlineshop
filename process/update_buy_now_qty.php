<?php
session_start();

$id  = (int) $_GET['id'];
$act = $_GET['act'];

if (!isset($_SESSION['buy_now'][$id])) {
    header("Location: ../checkout.php");
    exit;
}

if ($act === 'plus') {
    $_SESSION['buy_now'][$id]++;
}

if ($act === 'min') {
    $_SESSION['buy_now'][$id]--;
    if ($_SESSION['buy_now'][$id] < 1) {
        $_SESSION['buy_now'][$id] = 1;
    }
}

header("Location: ../checkout.php");
exit;
