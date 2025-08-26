<?php
// index.php
session_start();

// Database connection (in a real app, use proper credentials)
$db = new mysqli('localhost', 'username', 'password', 'gi_products');

// Check connection
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

// ---- Products from Database ----
$PRODUCTS = [];
$result = $db->query("SELECT * FROM products");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $PRODUCTS[] = $row;
    }
}

// Categories for filtering
$categories = ["Agriculture", "Handicraft", "Food", "Textile", "Manufactured", "Natural"];

// ---- Add to Cart ----
if (isset($_POST['add_to_cart'])) {
    $pid   = (int)($_POST['id'] ?? 0);
    $name  = trim($_POST['name'] ?? "");
    $price = (int)($_POST['price'] ?? 0);
    $qty   = max(1, (int)($_POST['qty'] ?? 1));
    $image = trim($_POST['image'] ?? "");

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    // If same product already in cart, just increase qty
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $pid) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }
    unset($item);
    if (!$found) {
        $_SESSION['cart'][] = [
            "id"=>$pid, 
            "name"=>$name, 
            "price"=>$price, 
            "qty"=>$qty,
            "image"=>$image
        ];
    }

    header("Location: cart.php");
    exit;
}

// ---- Search ----
$q = strtolower(trim($_GET['q'] ?? ""));
$filtered = $PRODUCTS;
if ($q !== "") {
    $filtered = array_filter($PRODUCTS, function($p) use ($q) {
        return strpos(strtolower($p['name']), $q) !== false;
    });
}

// ---- Cart count for navbar ----
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $it) $cartCount += $it['qty'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GI Tag Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .navbar-brand { font-weight: bold; }
    .product-card { transition: transform 0.3s; margin-bottom: 20px; }
    .product-card:hover { transform: translateY(-5px); }
    .cart-count { background: #ff5722; border-radius: 50%; padding: 2px 6px; font-size: 12px; }
    .footer { background: #283593; color: white; padding: 30px 0; }
    .footer a { color: #bbdefb; }
    .footer a:hover { color: white; }
    .product-img { height: 200px; object-fit: cover; }
    .category-filter { margin: 20px 0; }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
      <a class="navbar-brand" href="index.php">GI Products</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="search.php">Search</a></li>
          <li class="nav-item"><a class="nav-link" href="categories.php">Categories</a></li>
        </ul>
        <ul class="navbar-nav">
          <?php if(isset($_SESSION['user_logged_in'])): ?>
            <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
            <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
          <?php endif; ?>
          <li class="nav-item">
            <a class="nav-link position-relative" href="cart.php">
              Cart
              <?php if($cartCount > 0): ?>
                <span class="cart-count position-absolute top-0 start-100 translate-middle"><?= $cartCount ?></span>
              <?php endif; ?>
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="container my-5">
    <div class="row">
      <div class="col-md-12">
        <h1 class="text-center mb-4">GI Tag Products</h1>
        
        <!-- Search and Filter -->
        <div class="row mb-4">
          <div class="col-md-6">
            <form method="GET" class="d-flex">
              <input class="form-control me-2" type="search" name="q" placeholder="Search products..." value="<?= htmlspecialchars($q) ?>">
              <button class="btn btn-outline-primary" type="submit">Search</button>
            </form>
          </div>
          <div class="col-md-6">
            <select class="form-select" id="categoryFilter" onchange="filterProducts()">
              <option value="all">All Categories</option>
              <?php foreach($categories as $cat): ?>
                <option value="<?= strtolower($cat) ?>" <?= (isset($_GET['category']) && $_GET['category'] == strtolower($cat)) ? 'selected' : '' ?>>
                  <?= $cat ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- Product Grid -->
        <div class="row" id="productGrid">
          <?php foreach($filtered as $product): ?>
            <div class="col-md-4 col-lg-3" data-category="<?= strtolower($product['category']) ?>">
              <div class="card product-card h-100">
                <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($product['name']) ?>">
                <div class="card-body">
                  <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                  <p class="card-text text-muted">From: <?= htmlspecialchars($product['zone']) ?></p>
                  <p class="card-text"><strong>₹<?= number_format($product['price'], 2) ?></strong></p>
                </div>
                <div class="card-footer bg-white">
                  <form method="POST" class="d-inline">
                    <input type="hidden" name="add_to_cart" value="1">
                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                    <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
                    <input type="hidden" name="price" value="<?= $product['price'] ?>">
                    <input type="hidden" name="image" value="<?= htmlspecialchars($product['image']) ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                  </form>
                  <button class="btn btn-success btn-sm buy-now" data-id="<?= $product['id'] ?>">Buy Now</button>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-md-4">
          <h5>About GI Tags</h5>
          <p>Geographical Indication (GI) tags protect products that have a specific geographical origin and possess qualities due to that origin.</p>
        </div>
        <div class="col-md-4">
          <h5>Quick Links</h5>
          <ul class="list-unstyled">
            <li><a href="index.php">Home</a></li>
            <li><a href="search.php">Search Products</a></li>
            <li><a href="cart.php">Your Cart</a></li>
            <li><a href="login.php">Login/Register</a></li>
          </ul>
        </div>
        <div class="col-md-4">
          <h5>Contact Us</h5>
          <address>
            <strong>GI Products</strong><br>
            123 Heritage Lane<br>
            Cultural District, India<br>
            <abbr title="Phone">P:</abbr> +91 9876543210
          </address>
        </div>
      </div>
      <hr>
      <div class="text-center">
        <p>&copy; <?= date('Y') ?> GI Products. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Check login before buying
    document.querySelectorAll(".buy-now").forEach(btn => {
      btn.addEventListener("click", function() {
        <?php if(isset($_SESSION['user_logged_in'])): ?>
          // User is logged in, proceed with purchase
          window.location.href = 'checkout.php?product_id=' + this.dataset.id;
        <?php else: ?>
          // User not logged in, redirect to login
          if(confirm('You need to login to proceed with purchase. Go to login page?')) {
            window.location.href = 'login.php?redirect=checkout.php?product_id=' + this.dataset.id;
          }
        <?php endif; ?>
      });
    });

    // Filter products by category
    function filterProducts() {
      const category = document.getElementById('categoryFilter').value;
      const products = document.querySelectorAll('#productGrid > [data-category]');
      
      products.forEach(product => {
        if(category === 'all' || product.dataset.category === category) {
          product.style.display = 'block';
        } else {
          product.style.display = 'none';
        }
      });
      
      // Update URL without reloading
      const url = new URL(window.location.href);
      if (category === 'all') {
        url.searchParams.delete('category');
      } else {
        url.searchParams.set('category', category);
      }
      window.history.pushState({}, '', url);
    }

    // Initialize filter based on URL
    document.addEventListener('DOMContentLoaded', function() {
      const urlParams = new URLSearchParams(window.location.search);
      const category = urlParams.get('category');
      if (category) {
        document.getElementById('categoryFilter').value = category;
        filterProducts();
      }
    });
  </script>
</body>
</html>