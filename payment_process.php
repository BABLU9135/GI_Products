<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];
$payment_method = $_POST['payment_method'];

$total = $price * $quantity;

// save order
$sql = "INSERT INTO orders (user_id, product_id, quantity, total_price, payment_method, status) 
        VALUES ('$user_id', '$product_id', '$quantity', '$total', '$payment_method', 'Paid')";
mysqli_query($conn, $sql);

$order_id = mysqli_insert_id($conn);

// redirect to bill
header("Location: bill.php?order_id=".$order_id);
exit;
?>
