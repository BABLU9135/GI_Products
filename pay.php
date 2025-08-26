<?php
session_start();
$total = 0;
$products = [
    1 => ["name" => "Product A", "price" => 100],
    2 => ["name" => "Product B", "price" => 200],
    3 => ["name" => "Product C", "price" => 300],
];

if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $qty) {
        $total += $products[$id]['price'] * $qty;
    }
} else {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
    <style>
        body { font-family: Arial; text-align:center; background: #f4f4f4; padding: 50px; }
        .box { background: #fff; padding: 20px; border-radius: 8px; display: inline-block; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .btn { padding: 10px 15px; background: #283593; color: #fff; border-radius: 4px; text-decoration: none; }
        .btn:hover { background: #1a237e; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Total Amount: ₹<?= $total ?></h2>
        <p>(Here you can integrate Razorpay / PayPal / Stripe)</p>
        <a href="success.php" class="btn">Confirm Payment</a>
    </div>
</body>
</html>
