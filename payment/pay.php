<?php
session_start();
require 'midtrans_config.php';

$order_id = 'ORDER-' . time();
$gross_amount = $_SESSION['total_checkout'];

$params = [
    'transaction_details' => [
        'order_id' => $order_id,
        'gross_amount' => $gross_amount
    ],
    'customer_details' => [
        'first_name' => 'Customer',
        'email' => 'customer@email.com'
    ]
];

$snapToken = \Midtrans\Snap::getSnapToken($params);

echo json_encode(['token' => $snapToken]);
