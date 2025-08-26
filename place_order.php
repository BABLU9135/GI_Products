<?php
session_start();
if (!isset($_SESSION['user'])) { header("Location: login.php"); exit(); }
if (!isset($_SESSION['cart'])) { http_response_code(400); die("No product selected."); }
$product = $_SESSION['cart'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Place Order</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    html, body { height: 100%; font-family: 'Inter', sans-serif; }
    @keyframes pop { 0%{transform:scale(.96); opacity:0} 100%{transform:scale(1); opacity:1} }
    .animate-pop { animation: pop .4s ease-out both; }
    @keyframes shimmer { 0%{background-position:-200% 0} 100%{background-position:200% 0} }
    .shimmer { background: linear-gradient(90deg, rgba(255,255,255,0.08), rgba(255,255,255,0.18), rgba(255,255,255,0.08)); background-size:200% 100%; animation: shimmer 2s infinite; }
    .hidden-soft { display:none; }
  </style>
  <script>
    function selectMethod(method) {
      const upi = document.getElementById('upiForm');
      const card = document.getElementById('cardForm');
      upi.classList.add('hidden-soft'); card.classList.add('hidden-soft');
      if (method === 'UPI') upi.classList.remove('hidden-soft');
      if (method === 'Card') card.classList.remove('hidden-soft');
    }
    document.addEventListener('DOMContentLoaded', () => {
      const radios = document.querySelectorAll('input[name="payment"]');
      radios.forEach(r => r.addEventListener('change', e => selectMethod(e.target.value)));
    });
  </script>
</head>
<body class="min-h-full bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-slate-100">
  <div class="absolute inset-0 -z-10 opacity-30 bg-[radial-gradient(circle_at_20%_20%,rgba(34,197,94,0.55),transparent_40%),radial-gradient(circle_at_80%_30%,rgba(59,130,246,0.55),transparent_35%),radial-gradient(circle_at_50%_80%,rgba(234,179,8,0.5),transparent_40%)]"></div>

  <div class="max-w-5xl mx-auto px-4 py-12">
    <header class="flex items-center justify-between mb-8">
      <h1 class="text-2xl font-bold tracking-tight">Checkout</h1>
      <div class="text-sm text-slate-300">Logged in as <span class="font-semibold"><?php echo htmlspecialchars($_SESSION['user']); ?></span></div>
    </header>

    <div class="grid md:grid-cols-3 gap-6">
      <!-- Product summary -->
      <div class="md:col-span-1 bg-slate-800/60 border border-slate-700 rounded-2xl p-6 backdrop-blur-xl shadow-xl animate-pop">
        <div class="text-5xl mb-3"><?php echo htmlspecialchars($product['img'] ?? '🛒'); ?></div>
        <h2 class="text-xl font-semibold"><?php echo htmlspecialchars($product['name']); ?></h2>
        <p class="text-slate-300 mt-1">Price</p>
        <p class="text-2xl font-bold mt-1">₹<?php echo number_format($product['price']); ?></p>
        <div class="mt-4 text-xs text-slate-400">Secure checkout • Free returns • 1-year warranty</div>
      </div>

      <!-- Payment -->
      <div class="md:col-span-2 bg-slate-800/60 border border-slate-700 rounded-2xl p-6 backdrop-blur-xl shadow-xl animate-pop">
        <h3 class="text-lg font-semibold mb-4">Payment Method</h3>

        <form method="POST" action="success.php" class="space-y-5">
          <div class="grid gap-3 md:grid-cols-3">
            <label class="flex items-center gap-3 rounded-xl border border-slate-700 bg-slate-900/40 p-4 cursor-pointer hover:border-blue-500 transition">
              <input type="radio" name="payment" value="COD" required class="accent-blue-500">
              <div>
                <div class="font-semibold">Cash on Delivery</div>
                <div class="text-sm text-slate-400">Pay when you receive</div>
              </div>
            </label>
            <label class="flex items-center gap-3 rounded-xl border border-slate-700 bg-slate-900/40 p-4 cursor-pointer hover:border-blue-500 transition">
              <input type="radio" name="payment" value="UPI" class="accent-blue-500">
              <div>
                <div class="font-semibold">UPI</div>
                <div class="text-sm text-slate-400">GPay, PhonePe, Paytm</div>
              </div>
            </label>
            <label class="flex items-center gap-3 rounded-xl border border-slate-700 bg-slate-900/40 p-4 cursor-pointer hover:border-blue-500 transition">
              <input type="radio" name="payment" value="Card" class="accent-blue-500">
              <div>
                <div class="font-semibold">Credit / Debit Card</div>
                <div class="text-sm text-slate-400">Visa, MasterCard, RuPay</div>
              </div>
            </label>
          </div>

          <!-- UPI -->
          <div id="upiForm" class="hidden-soft rounded-xl border border-slate-700 bg-slate-900/40 p-4">
            <label class="block text-sm mb-2">Enter UPI ID</label>
            <input type="text" name="upi_id" placeholder="username@upi"
              class="w-full rounded-lg bg-slate-900/60 border border-slate-700 px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 transition"/>
            <div class="text-xs text-slate-400 mt-2">You’ll be asked to approve the payment in your UPI app.</div>
          </div>

          <!-- Card -->
          <div id="cardForm" class="hidden-soft rounded-xl border border-slate-700 bg-slate-900/40 p-4">
            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm mb-2">Card Number</label>
                <input type="text" name="card_number" maxlength="16" placeholder="1234 5678 9012 3456"
                  class="w-full rounded-lg bg-slate-900/60 border border-slate-700 px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 transition"/>
              </div>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm mb-2">Expiry (MM/YY)</label>
                  <input type="text" name="expiry" placeholder="08/28"
                    class="w-full rounded-lg bg-slate-900/60 border border-slate-700 px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 transition"/>
                </div>
                <div>
                  <label class="block text-sm mb-2">CVV</label>
                  <input type="password" name="cvv" maxlength="3" placeholder="***"
                    class="w-full rounded-lg bg-slate-900/60 border border-slate-700 px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500 transition"/>
                </div>
              </div>
            </div>
            <div class="text-xs text-slate-400 mt-2">Your card details are not stored. 256-bit SSL encryption.</div>
          </div>

          <button type="submit"
            class="w-full py-3 rounded-xl bg-gradient-to-r from-emerald-400 to-cyan-400 text-slate-900 font-semibold hover:opacity-95 active:opacity-90 transition shimmer">
            Pay Now
          </button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
