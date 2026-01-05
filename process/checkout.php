<?php
session_start();
include "../config/database.php";
header('Content-Type: application/json');

// Ambil mode checkout
$mode = $_POST['mode'] ?? 'cart';

// Ambil item checkout
if ($mode === 'buy_now' && !empty($_SESSION['buy_now'])) {
    $items = $_SESSION['buy_now'];
} elseif ($mode === 'cart' && !empty($_SESSION['checkout'])) {
    $items = $_SESSION['checkout'];
} else {
    echo json_encode([
        'status' => false,
        'message' => 'Tidak ada item checkout'
    ]);
    exit;
}

// Hitung total (WAJIB server-side)
$total = 0;
$item_details = [];

foreach ($items as $id => $qty) {
    $p = mysqli_fetch_assoc(mysqli_query(
        $conn,
        "SELECT id, name, price FROM products WHERE id=$id"
    ));

    if (!$p) continue;

    $subtotal = $p['price'] * $qty;
    $total += $subtotal;

    $item_details[] = [
        'id' => $p['id'],
        'price' => $p['price'],
        'quantity' => $qty,
        'name' => $p['name']
    ];
}

// ================= MIDTRANS =================

// CONFIG
require_once __DIR__ . '/../midtrans/Midtrans.php';

\Midtrans\Config::$serverKey = 'Mid-server-key_';
\Midtrans\Config::$isProduction = false;
\Midtrans\Config::$isSanitized = true;
\Midtrans\Config::$is3ds = true;

// DATA TRANSAKSI
$params = [
    'transaction_details' => [
        'order_id' => 'ORDER-' . time(),
        'gross_amount' => $total
    ],
    'item_details' => $item_details
];

// GENERATE TOKEN
$snapToken = \Midtrans\Snap::getSnapToken($params);

// RESPONSE KE JS
echo json_encode([
    'status' => true,
    'snapToken' => $snapToken,
    'mode' => $mode
]);
exit;
