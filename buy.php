<?php
session_start();

// ---- CONFIG: Dummy product list (id → name, price, image) ---- //
$products = [
    1 => ["name" => "Wireless Headphones", "price" => 1999, "img" => "🎧"],
    2 => ["name" => "Smart Watch", "price" => 2999, "img" => "⌚"],
    3 => ["name" => "Bluetooth Speaker", "price" => 1499, "img" => "🔊"],
];

// ---- Validate and stash product ---- //
if (isset($_GET['id']) && isset($products[$_GET['id']])) {
    $_SESSION['cart'] = $products[$_GET['id']];
} else {
    http_response_code(400);
    die("Invalid Product Selected!");
}

// ---- Redirect based on login ---- //
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
} else {
    header("Location: place_order.php");
    exit();
}
