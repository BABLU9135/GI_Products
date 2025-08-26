<?php
session_start();

$registerError = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registerError = "Enter a valid email.";
    } elseif (strlen($password) < 6) {
        $registerError = "Password must be at least 6 characters.";
    } else {
        // For demo: store in session (you should store in a DB)
        $_SESSION['registered_email'] = $email;
        $_SESSION['registered_password'] = $password;

        $success = "✅ Registration successful. You can now log in.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; display: flex; align-items: center; justify-content: center; height: 100vh; }
        .box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin-bottom: 10px; border-radius: 5px; border: 1px solid #ccc; }
        button { padding: 10px; background: #283593; color: white; border: none; width: 100%; border-radius: 5px; cursor: pointer; }
        .error { color: red; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>

<div class="box">
    <h2>Register</h2>
    <?php if ($registerError): ?>
        <p class="error"><?php echo htmlspecialchars($registerError); ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="success"><?php echo $success; ?></p>
        <a href="login.php">Go to Login →</a>
    <?php else: ?>
    <form method="POST">
    <input type="name" name="name" placeholder="Enter your first name" required>
    <input type="name" name="name" placeholder="Enter your last name" required>
    <input type="name" name="name" placeholder="Enter your surname" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password (min 6 chars)" required>
        <input type="password" name="confirm password" placeholder="Password (min 6 chars)" required>
        <button type="submit">Register</button>
    </form>
    <?php endif; ?>
</div>

</body>
</html>
