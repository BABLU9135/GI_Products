<?php
session_start();

// In a real application, you would connect to a database to verify user credentials.
// For this example, we will use a simple hardcoded check.
$validEmail = "vishawakarmabablu2005@gmail.com";
$validPassword = "123456"; // Use a secure password hashing method in a real application.

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === $validEmail && $password === $validPassword) {
        $_SESSION['loggedin'] = true;
        $_SESSION['user_email'] = $email;
        $_SESSION['login_success'] = true;

        // Handle buy_now if coming from buy_now
        if (isset($_GET['buy']) && $_GET['buy'] == 1) {
            $name = $_GET['name'] ?? '';
            $price = floatval($_GET['price'] ?? 0);
            $image = $_GET['image'] ?? '';

            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            // Add the product to cart
            $_SESSION['cart'][] = [
                'name'     => $name,
                'price'    => $price,
                'image'    => $image,
                'quantity' => 1
            ];

            // Redirect to the specified page (e.g., cart.php)
            $redirectTo = $_GET['redirect'] ?? 'index.php';
            header("Location: $redirectTo");
            exit;
        }

        // Normal redirect
        // Redirect back to bill.php or admin.php
        if (!empty($_SESSION['redirect_after_login'])) {
            $redirectTo = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirectTo");
        } else {
            header('Location: index.php');
        }
        exit;
    } else {
        $loginError = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login - GI Stores</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.5s ease-out forwards;
        }
        .hover-scale {
            transition: transform 0.2s ease;
        }
        .hover-scale:hover {
            transform: scale(1.02);
        }
        .input-focus {
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .input-focus:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-100 to-gray-200 min-h-screen flex items-center justify-center p-4 sm:p-8">
    <div class="login-container bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 animate-fadeInUp hover-scale">
        <div class="text-center">
            <h2 class="text-3xl font-bold text-gray-800 mb-6">🛍️ User Login</h2>
        </div>
        <?php if (!empty($_SESSION['login_success'])): ?>
            <p class="text-green-600 text-lg font-semibold text-center mb-4">✅ Login Successful!</p>
            <?php unset($_SESSION['login_success']); ?>
        <?php endif; ?>
        <?php if ($loginError): ?>
            <p class="text-red-500 text-center mb-4"><?php echo htmlspecialchars($loginError); ?></p>
        <?php endif; ?>
        <form method="POST" action="login.php" class="space-y-6">
            <div>
                <input type="email" name="email" placeholder="Email" required
                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none input-focus"
                       autocomplete="email">
            </div>
            <div>
                <input type="password" name="password" placeholder="Password" required
                       class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none input-focus"
                       autocomplete="current-password">
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700 transition-colors duration-200 font-semibold">
                Login
            </button>
        </form>
        <p class="text-center mt-4 text-gray-600">
            Don't have an account? <a href="register.php" class="text-blue-600 hover:underline">Register here</a>
        </p>
        <div class="mt-4 text-center">
            <a href="index.php" class="inline-block text-blue-600 hover:text-blue-700 transition-colors duration-200">
                ⬅ Back to Store
            </a>
        </div>
    </div>
</body>
</html>