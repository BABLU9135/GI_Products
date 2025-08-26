<?php
session_start();

// In a real application, this data would come from a database.
$products = $_SESSION['giProducts'] ?? [];

$filteredProducts = $products;

// Check for a search query
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $searchQuery = strtolower($_GET['search']);
    $filteredProducts = array_filter($filteredProducts, function($product) use ($searchQuery) {
        return str_contains(strtolower($product['name']), $searchQuery) || 
               str_contains(strtolower($product['category']), $searchQuery) ||
               str_contains(strtolower($product['zone']), $searchQuery);
    });
}

// Check for a category filter
if (isset($_GET['category']) && $_GET['category'] !== 'all') {
    $categoryFilter = strtolower($_GET['category']);
    $filteredProducts = array_filter($filteredProducts, function($product) use ($categoryFilter) {
        return strtolower($product['category']) === $categoryFilter;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GI Product Search</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f9f9f9; }
    header { background-color: #3949ab; color: white; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; }
    .search-bar { text-align: center; margin: 20px; }
    #searchInput { width: 80%; max-width: 400px; padding: 12px; font-size: 16px; border: 1px solid #ccc; border-radius: 6px; }
    .filter-bar { text-align: center; margin-bottom: 20px; }
    .results-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; padding: 20px; }
    .product-card { background: white; border: 1px solid #ddd; border-radius: 8px; padding: 15px; text-align: center; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
    .product-card img { width: 100%; height: 150px; object-fit: cover; border-radius: 5px; }
    .product-card h3 { margin: 10px 0 5px; }
    .product-card p { margin: 4px 0; }
    .product-card button { padding: 8px 14px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
    .product-card button:hover { background: #218838; }
  </style>
</head>
<body>

<header>
  GI Product Search
</header>

<form method="GET" action="search.php">
    <div class="search-bar">
        <input type="text" id="searchInput" name="search" placeholder="Search for products..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
    </div>
    <div class="filter-bar">
        <label for="categoryFilter">Filter by Category:</label>
        <select id="categoryFilter" name="category" onchange="this.form.submit()">
            <option value="all">All Categories</option>
            <option value="agriculture" <?php echo (isset($_GET['category']) && $_GET['category'] === 'agriculture') ? 'selected' : ''; ?>>Agriculture</option>
            <option value="handicraft" <?php echo (isset($_GET['category']) && $_GET['category'] === 'handicraft') ? 'selected' : ''; ?>>Handicraft</option>
            <option value="food" <?php echo (isset($_GET['category']) && $_GET['category'] === 'food') ? 'selected' : ''; ?>>Food</option>
            <option value="textile" <?php echo (isset($_GET['category']) && $_GET['category'] === 'textile') ? 'selected' : ''; ?>>Textile</option>
        </select>
        <button type="submit">Search</button>
    </div>
</form>

<div id="searchResults" class="results-container">
    <?php if (!empty($filteredProducts)): ?>
        <?php foreach ($filteredProducts as $product): ?>
            <div class="product-card">
                <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p>From: <?php echo htmlspecialchars($product['zone']); ?></p>
                <p>₹<?php echo htmlspecialchars($product['price'] ?? 'N/A'); ?></p>
                <button onclick="window.location.href='index.php?action=add_to_cart&name=<?php echo urlencode($product['name']); ?>&price=<?php echo urlencode($product['price'] ?? 0); ?>&image=<?php echo urlencode($product['image']); ?>'">Add to Cart</button>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="text-align: center; width: 100%;">No products found.</p>
    <?php endif; ?>
</div>

</body>
</html>