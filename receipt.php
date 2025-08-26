<?php
session_start();

// Dummy customer name (you can replace this with actual login system)
$customer_name = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';

// Get payment info
$method = $_POST['method'] ?? $_GET['method'] ?? 'Unknown';
$txn_id = $_GET['txn_id'] ?? 'N/A';

// Ensure cart is not empty
if (empty($_SESSION['cart'])) {
    echo "Cart is empty!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Receipt - GI Stores</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn {
      animation: fadeIn 0.5s ease-out forwards;
    }
    .hover-scale {
      transition: transform 0.2s ease;
    }
    .hover-scale:hover {
      transform: scale(1.02);
    }
  </style>
</head>
<body class="bg-gradient-to-br from-gray-100 to-gray-200 min-h-screen flex items-center justify-center p-4 sm:p-8">
  <div class="receipt bg-white rounded-2xl shadow-2xl max-w-2xl w-full p-8 animate-fadeIn hover-scale">
    <div class="text-center">
      <h1 class="text-4xl font-bold text-gray-800 mb-2">🛍️ GI Stores</h1>
      <h2 class="text-2xl font-semibold text-gray-600">Payment Receipt</h2>
    </div>
    <div class="mt-6 space-y-3 text-gray-700">
      <p class="text-lg"><span class="font-medium">Customer:</span> <?php echo htmlspecialchars($customer_name); ?></p>
      <p class="text-lg"><span class="font-medium">Payment Method:</span> <?php echo htmlspecialchars($method); ?></p>
      <?php if ($method === 'UPI'): ?>
        <p class="text-lg"><span class="font-medium">Transaction ID:</span> <?php echo htmlspecialchars($txn_id); ?></p>
      <?php endif; ?>
    </div>

    <div class="mt-8">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-separate border-spacing-y-2">
          <thead>
            <tr class="text-gray-600 text-sm uppercase">
              <th class="p-4 bg-gray-50 rounded-l-lg">Product</th>
              <th class="p-4 bg-gray-50 text-center">Quantity</th>
              <th class="p-4 bg-gray-50 text-center">Price (₹)</th>
              <th class="p-4 bg-gray-50 text-center rounded-r-lg">Total (₹)</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $grand_total = 0;
            foreach ($_SESSION['cart'] as $item):
                $total = $item['price'] * $item['quantity'];
                $grand_total += $total;
            ?>
            <tr class="bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
              <td class="p-4 rounded-l-lg"><?php echo htmlspecialchars($item['name']); ?></td>
              <td class="p-4 text-center"><?php echo $item['quantity']; ?></td>
              <td class="p-4 text-center"><?php echo number_format($item['price'], 2); ?></td>
              <td class="p-4 text-center rounded-r-lg"><?php echo number_format($total, 2); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p class="text-right text-xl font-bold text-gray-800 mt-6">Grand Total: ₹<?php echo number_format($grand_total, 2); ?></p>
    </div>

    <div class="mt-8 text-center">
      <p class="text-2xl font-semibold text-green-600">✅ Thank you for your order!</p>
    </div>

    <div class="mt-6 text-center">
      <a href="index.php" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-full hover:bg-blue-700 transition-colors duration-200">
        ⬅ Back to Store
      </a>
    </div>
  </div>
</body>
</html>