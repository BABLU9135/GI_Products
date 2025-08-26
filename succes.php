<?php
session_start();
$_SESSION['cart'] = []; // Empty cart after payment
?>
<!DOCTYPE html>
<html>
<head><title>Success</title></head>
<body style="text-align:center; font-family:Arial;">
    <h1>✅ Payment Successful!</h1>
    <p>Thank you for your purchase.</p>
    <a href="index.php">Back to Shop</a>
</body>
</html>
