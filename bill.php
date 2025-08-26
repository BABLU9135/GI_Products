<?php
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Not logged in — store the page they tried to access
    $_SESSION['redirect_after_login'] = 'bill.php';
    header("Location: login.php");
    exit;
}


if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Receipt</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      padding: 20px;
      background: #f4f4f4;
    }
    h1 {
      text-align: center;
      color: #2c3e50;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      margin-top: 20px;
    }
    th, td {
      padding: 12px;
      text-align: left;
      border: 1px solid #ddd;
    }
    th {
      background: #27ae60;
      color: white;
    }
    .total {
      text-align: right;
      font-size: 18px;
      margin-top: 20px;
      font-weight: bold;
    }
    .btn {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 20px;
      background: #27ae60;
      color: white;
      text-decoration: none;
      border-radius: 5px;
    }
    .btn:hover {
      background: #219150;
    }
  </style>
</head>
<body>

<h1>🧾 Payment Receipt</h1>

<table>
  <tr>
    <th>Name</th>
    <th>Price (₹)</th>
    <th>Quantity</th>
    <th>Total (₹)</th>
  </tr>

  <?php
    $grand_total = 0;
    foreach ($_SESSION['cart'] as $item):
        $total = $item['price'] * $item['quantity'];
        $grand_total += $total;
  ?>
    <tr>
      <td><?php echo $item['name']; ?></td>
      <td><?php echo $item['price']; ?></td>
      <td><?php echo $item['quantity']; ?></td>
      <td><?php echo $total; ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<p class="total">Grand Total: ₹<?php echo $grand_total; ?></p>

<a href="index.php" class="btn">🏠 Back to Store</a>

<?php
// ✅ Optional: Clear the cart after payment
unset($_SESSION['cart']);
?>

</body>
</html>
