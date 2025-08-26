<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
if (!isset($_SESSION['cart'])) { http_response_code(400); die("No product selected."); }
$product = $_SESSION['cart'];

$method = $_POST['payment'] ?? null;
if (!$method) { http_response_code(400); die("No payment method selected."); }

$upi = $_POST['upi_id'] ?? "";
$card = $_POST['card_number'] ?? "";

function h($v){ return htmlspecialchars($v ?? "", ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Payment Success</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    html, body { height: 100%; font-family: 'Inter', sans-serif; }
    /* Check animation */
    .checkmark {
      width: 88px; height: 88px; border-radius: 50%; background: #22c55e;
      position: relative; display: inline-block;
      box-shadow: 0 10px 30px rgba(34,197,94,.35);
    }
    .checkmark:before {
      content: ""; position: absolute; inset: 0; border-radius: 50%;
      background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.4), transparent 60%);
    }
    .tick {
      position: absolute; left: 24px; top: 42px; width: 42px; height: 8px; background: #fff;
      transform: rotate(-45deg); transform-origin: left center; border-radius: 4px;
      animation: draw1 .5s .2s both ease-out;
    }
    .tick:after {
      content: ""; position: absolute; left: -12px; top: -20px; width: 20px; height: 8px; background: #fff;
      transform: rotate(90deg); border-radius: 4px;
      animation: draw2 .4s .4s both ease-out;
    }
    @keyframes draw1 { from{width:0} to{width:42px} }
    @keyframes draw2 { from{height:0} to{height:20px} }
    @keyframes fadeUp { from{opacity:0; transform: translateY(8px)} to{opacity:1; transform: translateY(0)} }
    .fadeUp { animation: fadeUp .5s ease-out both; }
  </style>
</head>
<body class="min-h-full bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-100">
  <div class="absolute inset-0 -z-10 opacity-30 bg-[radial-gradient(circle_at_20%_20%,rgba(34,197,94,0.55),transparent_40%),radial-gradient(circle_at_80%_30%,rgba(59,130,246,0.55),transparent_35%),radial-gradient(circle_at_50%_80%,rgba(234,179,8,0.5),transparent_40%)]"></div>

  <div class="max-w-xl mx-auto px-6 py-16 text-center">
    <div class="inline-block mb-6">
      <div class="checkmark">
        <div class="tick"></div>
      </div>
    </div>
    <h1 class="text-3xl font-bold tracking-tight fadeUp">Payment Successful</h1>
    <p class="text-slate-300 mt-2 fadeUp">Thanks! Your order is confirmed and on its way.</p>

    <div class="mt-8 bg-slate-800/60 border border-slate-700 rounded-2xl p-6 text-left backdrop-blur-xl shadow-xl fadeUp">
      <div class="flex items-center justify-between">
        <div class="text-lg font-semibold"><?php echo h($product['name']); ?></div>
        <div class="text-lg font-bold">₹<?php echo number_format($product['price']); ?></div>
      </div>
      <div class="mt-2 text-sm text-slate-300">Payment Method: <span class="font-semibold"><?php echo h($method); ?></span></div>
      <?php if ($method === "UPI" && !empty($upi)): ?>
        <div class="mt-1 text-sm text-slate-300">UPI ID: <span class="font-mono"><?php echo h($upi); ?></span></div>
      <?php endif; ?>
      <?php if ($method === "Card" && !empty($card)): $last4 = substr(preg_replace('/\D/','', $card), -4); ?>
        <div class="mt-1 text-sm text-slate-300">Card: **** **** **** <?php echo h($last4); ?></div>
      <?php endif; ?>
    </div>

    <a href="index.php" class="inline-block mt-8 px-5 py-3 rounded-xl bg-gradient-to-r from-blue-500 to-cyan-400 text-slate-900 font-semibold hover:opacity-95 active:opacity-90 transition">
      Back to Home
    </a>
  </div>
</body>
</html>
<?php
// Clear cart after showing success
unset($_SESSION['cart']);
?>
