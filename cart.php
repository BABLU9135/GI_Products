<?php
session_start();

// ✅ Handle cart actions
if (isset($_GET['action'])) {
    if ($_GET['action'] == "remove" && isset($_GET['name'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['name'] == $_GET['name']) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
    }

    if ($_GET['action'] == "increase" && isset($_GET['name'])) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['name'] == $_GET['name']) {
                $item['quantity']++;
                break;
            }
        }
    }

    if ($_GET['action'] == "decrease" && isset($_GET['name'])) {
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['name'] == $_GET['name'] && $item['quantity'] > 1) {
                $item['quantity']--;
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shopping Cart</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #f8f9fa;
      color: #333;
    }
    header {
      background: #2c3e50;
      color: #fff;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    header h1 { margin: 0; font-size: 24px; }
    header a { color: #fff; text-decoration: none; font-size: 18px; }

    .container {
      padding: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    table th, table td {
      padding: 12px 15px;
      text-align: center;
      border-bottom: 1px solid #ddd;
    }
    table th {
      background: #27ae60;
      color: #fff;
    }
    table img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 6px;
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      transition: 0.3s ease;
      margin: 2px;
    }
    .btn-remove { background: #e74c3c; color: #fff; }
    .btn-remove:hover { background: #c0392b; }
    .btn-inc { background: #27ae60; color: #fff; }
    .btn-inc:hover { background: #219150; }
    .btn-dec { background: #f39c12; color: #fff; }
    .btn-dec:hover { background: #d68910; }

    .total {
      text-align: right;
      margin-top: 20px;
      font-size: 18px;
      font-weight: bold;
    }

    .empty {
      text-align: center;
      font-size: 20px;
      color: #555;
      margin-top: 50px;
    }

    /* Modal Styling */
    #paymentModal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.6);
    }
    .modal-content {
      background-color: #fff;
      margin: 5% auto;
      padding: 30px 20px;
      border: 1px solid #888;
      width: 90%;
      max-width: 400px;
      border-radius: 10px;
      position: relative;
      text-align: center;
    }
    .modal-content img {
      width: 180px;
      height: 180px;
      margin: 10px 0;
    }
    .close {
      position: absolute;
      top: 10px;
      right: 20px;
      color: red;
      font-size: 24px;
      font-weight: bold;
      cursor: pointer;
    }
    input[type="text"] {
      width: 90%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
    }
    /* Button Styling */
.btn-order {
  background: linear-gradient(135deg, #4CAF50, #2e7d32); /* green gradient */
  color: white;
  font-size: 18px;
  font-weight: bold;
  padding: 14px 40px;
  border: none;
  border-radius: 50px; /* rounded button */
  cursor: pointer;
  box-shadow: 0px 4px 10px rgba(0,0,0,0.2);
  transition: all 0.3s ease-in-out;
}

/* Hover Effect */
.btn-order:hover {
  background: linear-gradient(135deg, #43a047, #1b5e20);
  transform: scale(1.05);
  box-shadow: 0px 6px 14px rgba(0,0,0,0.25);
}

/* Click Effect */
.btn-order:active {
  transform: scale(0.95);
}

/* Responsive */
@media (max-width: 600px) {
  .btn-order {
    width: 80%;
    font-size: 16px;
    padding: 12px 0;
  }
}
  </style>
</head>
<body>

  <header>
    <h1>Your Shopping Cart</h1>
    <a href="index.php">⬅ Back to Store</a>
  </header>

  <div class="container">
    <?php if (!empty($_SESSION['cart'])): ?>
      <table>
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
          <th>Action</th>
        </tr>
        <?php 
        $grand_total = 0;
        foreach ($_SESSION['cart'] as $item): 
            $total = $item['price'] * $item['quantity'];
            $grand_total += $total;
        ?>
          <tr>
            <td><img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>"></td>
            <td><?php echo $item['name']; ?></td>
            <td>₹<?php echo $item['price']; ?></td>
            <td>
              <a href="cart.php?action=decrease&name=<?php echo urlencode($item['name']); ?>" class="btn btn-dec">-</a>
              <?php echo $item['quantity']; ?>
              <a href="cart.php?action=increase&name=<?php echo urlencode($item['name']); ?>" class="btn btn-inc">+</a>
            </td>
            <td>₹<?php echo $total; ?></td>
            <td>
              <a href="cart.php?action=remove&name=<?php echo urlencode($item['name']); ?>" class="btn btn-remove">Remove</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>

      <p class="total">Grand Total: ₹<?php echo $grand_total; ?></p>

      <!-- Pay Now Button -->
      <div style="text-align: center; margin-top: 30px;">
  <button class="btn-order" onclick="openPaymentModal()">💳 PLACE ORDER</button>
</div>
    <?php else: ?>
      <p class="empty">🛒 Your cart is empty!</p>
    <?php endif; ?>
  </div>

  <!-- Payment Modal -->
  <div id="paymentModal">
    <div class="modal-content">
      <span class="close" onclick="closePaymentModal()">&times;</span>
      <h3>Select Payment Method</h3>
      <button class="btn btn-inc" onclick="showCOD()">Cash on Delivery</button>
      <button class="btn btn-inc" onclick="showUPI()">UPI</button>

      <!-- COD Form -->
      <div id="codSection" style="display:none; margin-top:20px;">
        <form method="POST" action="receipt.php">
          <input type="hidden" name="method" value="COD">
          <button type="submit" class="btn btn-inc">Confirm COD</button>
        </form>
      </div>

      <!-- UPI Section -->
      <div id="upiSection" style="display:none; margin-top:20px;">
        <p><strong>Scan QR to Pay</strong></p>
        <img src="QR.png" alt="QR Code">
        <p style="margin: 5px 0;">UPI ID: <small>vishawakarmabablu2005@okicici</small></p>
        <p style="margin: 10px 0;">Pay Rupees ₹<?php echo $grand_total; ?></p>
        <input type="text" id="transactionId" placeholder="Enter Transaction ID">
        <button class="btn btn-inc" onclick="submitUPIPayment()">Payment Done</button>
      </div>
    </div>
  </div>

  <!-- JS for Modal -->
  <script>
    
    function openPaymentModal() {
      document.getElementById('paymentModal').style.display = 'block';
    }

    function closePaymentModal() {
      document.getElementById('paymentModal').style.display = 'none';
      document.getElementById('codSection').style.display = 'none';
      document.getElementById('upiSection').style.display = 'none';
    }

    function showCOD() {
      document.getElementById('codSection').style.display = 'block';
      document.getElementById('upiSection').style.display = 'none';
    }

    function showUPI() {
      document.getElementById('upiSection').style.display = 'block';
      document.getElementById('codSection').style.display = 'none';
    }

    function submitUPIPayment() {
      const txn = document.getElementById('transactionId').value.trim();
      if (!txn) {
        alert("Please enter a transaction ID.");
        return;
      }
      window.location.href = "receipt.php?method=UPI&txn_id=" + encodeURIComponent(txn);
    }
  </script>

</body>
</html>
    