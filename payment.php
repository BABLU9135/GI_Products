<?php
session_start();
include 'config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php?redirect=payment.php&product_id=".$_GET['product_id']);
    exit;
}

$product_id = $_GET['product_id'];

// product details fetch
$sql = "SELECT * FROM products WHERE id='$product_id'";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);
?>

<h2>Payment Page</h2>
<p>Product: <?php echo $product['name']; ?></p>
<p>Price: <?php echo $product['price']; ?></p>

<form method="POST" action="process_payment.php">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
    <input type="hidden" name="price" value="<?php echo $product['price']; ?>">

    <label>Quantity:</label>
    <input type="number" name="quantity" value="1" min="1" required><br>

    <label>Select Payment Method:</label><br>
    <input type="radio" name="payment_method" value="card" required> Card <br>
    <input type="radio" name="payment_method" value="qr" required> QR/UPI <br>
    <input type="radio" name="payment_method" value="cod" required> Cash on Delivery <br><br>

    <button type="submit">Pay Now</button>
</form>
