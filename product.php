<?php
session_start();
$products = $_SESSION['giProducts'] ?? [];

if(!isset($_GET['id']) || !isset($products[$_GET['id']])){
    die("Invalid Product!");
}

$product = $products[$_GET['id']];
?>

<!DOCTYPE html>
<html>
<head>
  <title><?php echo htmlspecialchars($product['name']); ?> - Buy Now</title>
  <style>
    .card { border:1px solid #ccc; padding:20px; width:300px; margin:auto; text-align:center; }
    img { max-width:100%; height:200px; object-fit:cover; }
    button { padding:10px 15px; margin:5px; }
  </style>
</head>
<body>

<div class="card">
  <h2><?php echo htmlspecialchars($product['name']); ?></h2>
  <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product">
  <p><b>Category:</b> <?php echo htmlspecialchars($product['category']); ?></p>
  <p><b>Zone:</b> <?php echo htmlspecialchars($product['zone']); ?></p>
  
  <form method="post" action="payment.php">
    <input type="hidden" name="pname" value="<?php echo htmlspecialchars($product['name']); ?>">
    <input type="hidden" name="pcategory" value="<?php echo htmlspecialchars($product['category']); ?>">
    <input type="hidden" name="pzone" value="<?php echo htmlspecialchars($product['zone']); ?>">
    <input type="hidden" name="pimage" value="<?php echo htmlspecialchars($product['image']); ?>">
    <button type="submit">Proceed to Payment</button>
  </form>
</div>

</body>
</html>
