<?php
require 'midtrans_config.php';

$notif = new \Midtrans\Notification();

$order_id = $notif->order_id;
$status   = $notif->transaction_status;

// UPDATE DATABASE
// success | pending | cancel | expire
