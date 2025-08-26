<?php
session_start();

// In a real application, this data would come from a database.
// We'll use a session variable that might be populated by the admin panel.
$products = $_SESSION['giProducts'] ?? [];
$selectedCategory = isset($_GET['category']) ? $_GET['category'] : '';
$categories = ["Agriculture", "Handicraft", "Food", "Textile"];

// Category map for data-category attributes to match the filter values
$categoryMap = [
    "Agriculture" => "agriculture",
    "Handicraft" => "handicrafts",
    "Food" => "food",
    "Textile" => "textiles",
    "manufactured goods" => "manufactured",
    "natural product" => "natural"
];

// ---------- CART & BUY-NOW HANDLERS (server-side) ----------
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $name = isset($_GET['name']) ? trim($_GET['name']) : '';
    $price = isset($_GET['price']) ? floatval($_GET['price']) : 0;
    $image = isset($_GET['image']) ? trim($_GET['image']) : '';

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if ($action === 'add_to_cart') {
        // Check if product already exists in cart
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['name'] === $name) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }

        // If not found, add new item
        if (!$found) {
            $_SESSION['cart'][] = [
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => 1
            ];
        }

        // Show confirmation message
        $_SESSION['message'] = "Product added to cart successfully!";
        header("Location: index.php");
        exit();
    }

    if ($action === 'buy_now') {
        // Require login before buying
        if (empty($_SESSION['loggedin'])) {
            // Send to login with details to add after login
            $qs = http_build_query([
                'redirect' => 'cart.php',
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'buy' => 1
            ]);
            header("Location: login.php?$qs");
            exit();
        } else {
            // Already logged in → add to cart and go to cart
            $_SESSION['cart'][] = [
                'name' => $name,
                'price' => $price,
                'image' => $image,
                'quantity' => 1
            ];
            header("Location: cart.php");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GI Tag Products</title>
    <style>
        .product {
            border: 1px solid #ccc;
            padding: 15px;
            margin: 10px;
            display: inline-block;
            width: 200px;
            text-align: center;
        }
        .product img {
            max-width: 100%;
            height: 120px;
            object-fit: cover;
        }
        .categories a {
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
        }
        /* --- Header / Navbar --- */
        header nav a {
            color: #fff !important; /* keep navbar links white */
            font-weight: bold;
            text-decoration: none;
            margin-left: 15px;
            transition: color 0.3s ease;
        }
        header nav a:hover { 
            color: #ffca28; 
        }
        .header-links { 
            display: flex; 
            gap: 8px; 
            align-items: center; 
        }
        .nav-link { 
            color: white; 
            text-decoration: none; 
            font-weight: bold; 
            font-size: 16px; 
            transition: color 0.3s ease; 
        }
        .nav-link:hover { 
            color: #ffca28; 
        }
        .cart-icon { 
            font-size: 18px; 
        }
        header { 
            display: flex; 
            align-items: center; 
            background: #283593; 
            padding: 15px 30px; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.07); 
            color: #fff; 
            justify-content: space-between; 
            transition: background 0.5s ease-in-out; 
        }
        header:hover { 
            background: #1a237e; 
        }
        header h1 { 
            margin: 0; 
            font-size: 24px; 
        }
        .logo { 
            height: 50px; 
            width: auto; 
            margin-right: 20px; 
        }
        .site-title { 
            color: #fff; 
            font-size: 28px; 
            font-family: sans-serif; 
            margin: 0; 
        }
        /* --- Buttons --- */
        button { 
            background-color: #00bcd4; 
            border: none; 
            color: white; 
            padding: 8px 15px; 
            margin-left: 10px; 
            cursor: pointer; 
            border-radius: 3px; 
            font-size: 14px; 
        }
        button:hover { 
            background-color: #0097a7; 
        }
        /* --- General --- */
        body { 
            margin: 0; 
            font-family: Arial, sans-serif; 
            background: #f5f5f5; 
        }
        /* --- Footer --- */
        footer { 
            background-color: #222; 
            color: #fff; 
            padding: 30px 0; 
            font-family: sans-serif; 
        }
        .footer-container { 
            display: flex; 
            flex-wrap: wrap; 
            justify-content: space-around; 
            padding: 0 20px; 
        }
        .footer-box { 
            width: 200px; 
            margin-bottom: 20px; 
        }
        .footer-box h3 { 
            border-bottom: 2px solid #fff; 
            padding-bottom: 10px; 
        }
        .footer-box p, .footer-box a { 
            color: #bbb; 
            font-size: 14px; 
            margin: 6px 0; 
            text-decoration: none; 
        }
        .footer-bottom { 
            text-align: center; 
            margin-top: 20px; 
            font-size: 14px; 
            color: #aaa; 
        }
        /* --- Product Grid --- */
        .category-section { 
            margin: 20px; 
        }
        .category-title { 
            font-size: 22px; 
            font-weight: bold; 
            margin-bottom: 10px; 
        }
        .product-grid { 
            display: flex; 
            flex-wrap: wrap; 
            gap: 20px; 
        }
        .product-card { 
            background: white; 
            border-radius: 8px; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.1); 
            padding: 10px; 
            width: 200px; 
            text-align: center; 
        }
        .product-card img { 
            width: 100%; 
            height: 150px; 
            object-fit: cover; 
            border-radius: 5px; 
        }
        .product-card h3 { 
            margin: 8px 0 4px; 
            font-size: 18px; 
        }
        .product-card p { 
            margin: 0 0 8px; 
            color: #555; 
            font-size: 14px; 
        }
        .product-card button { 
            background: orange; 
            border: none; 
            padding: 6px 12px; 
            margin: 3px; 
            border-radius: 5px; 
            cursor: pointer; 
            color: white; 
            font-weight: bold; 
        }
        .product-card button:hover { 
            background: #ff9800; 
        }
        /* --- Filter --- */
        .filter-section { 
            margin: 20px; 
        }
        .filter-section select { 
            padding: 8px 10px; 
            font-size: 15px; 
        }
        /* --- Cart Box (if used elsewhere) --- */
        #cart-section { 
            margin: 30px; 
            padding: 20px; 
            background: #fffde7; 
            border: 1px solid #fbc02d; 
            border-radius: 10px; 
        }
        #cart-container { 
            display: flex; 
            flex-direction: column; 
            gap: 20px; 
        }
        .cart-category { 
            margin-bottom: 10px; 
        }
        .cart-category h3 { 
            margin-bottom: 5px; 
            color: #333; 
        }
        .cart-item { 
            padding: 8px; 
            background: #fff9c4; 
            border-radius: 6px; 
            margin-left: 10px; 
        }
        /* --- Footer slider images --- */
        .footer-slider { 
            display: flex; 
            width: max-content; 
            animation: slideLeft 20s linear infinite; 
            gap: 20px; 
            justify-content: center; 
            align-items: center; 
        }
        .footer-slider img { 
            width: 100px; 
            height: 100px; 
            border-radius: 10px; 
            object-fit: cover; 
            border: 2px solid white; 
        }
        @keyframes slideLeft { 
            0% { transform: translateX(100%); } 
            100% { transform: translateX(-100%); } 
        }
        .fog { 
            height: 100%; 
            width: 100%; 
            position: absolute; 
            left: 0; 
            top: 0; 
            z-index: 0; 
        }
    </style>
</head>
<body>
    <header>
        <h1>GI Products</h1>
        <nav>
            <a href="index.php">Home</a>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
                <a href="cart.php">Cart 🛒</a>
                <a href="profile.php">Profile</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php" style="color:white; text-decoration:none; margin-right:15px;">Login</a>
            <?php endif; ?>
        </nav>
    </header>
    <hr>
    <!-- Filter -->
    <section class="filter-section">
        <h2>Filter by Category</h2>
        <select id="categoryFilter" onchange="filterProducts()">
            <option value="all">All Categories</option>
            <option value="agriculture">Agriculture</option>
            <option value="handicrafts">Handicrafts</option>
            <option value="textiles">Textiles</option>
            <option value="food">Food Items</option>
            <option value="manufactured">Manufactured Goods</option>
            <option value="natural">Natural Products</option>
        </select>
    </section>
    <!-- Featured Products -->
    <section class="products">
        <h2>Featured GI Products</h2>
        <div class="product-grid" id="productGrid">
            <!-- Agriculture -->
            <div class="product-card" data-category="agriculture">
                <img src="https://tse1.mm.bing.net/th/id/OIP.-ht9SFOC2O-KzSDjW0pAFQHaHa?pid=Api&rs=1&c=1&qlt=95&w=104&h=104" alt="Alphonso Mango">
                <h3>Alphonso Mango</h3>
                <p>From Maharashtra</p>
                <p>₹300 per dozen</p>
                <button onclick="addToCart('Alphonso Mango',300,'https://upload.wikimedia.org/wikipedia/commons/4/4f/Alphonso_mangoes.jpg')">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://tse1.mm.bing.net/th/id/OIP.Bxce6MgK0InXGt3KC-eSxQHaE8?pid=Api&P=0&h=180" alt="Basmati Rice">
                <h3>Basmati Rice</h3>
                <p>From Punjab & Haryana</p>
                <p>₹120 per kg</p>
                <button onclick="addToCart('Basmati Rice',120)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://tse4.mm.bing.net/th/id/OIP.ftUCFywyvoormFCMTXjDBAHaFc?pid=Api&P=0&h=180" alt="Darjeeling Tea Leaves">
                <h3>Darjeeling Tea Leaves</h3>
                <p>From West Bengal</p>
                <p>₹500 per 250g</p>
                <button onclick="addToCart('Darjeeling Tea Leaves',500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://tse1.mm.bing.net/th/id/OIP.wJB4yxin8lViWTYIwAoKEgHaEK?pid=Api&P=0&h=180" alt="Nagpur Orange">
                <h3>Nagpur Orange</h3>
                <p>From Maharashtra</p>
                <p>₹200 per dozen</p>
                <button onclick="addToCart('Nagpur Orange',200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://reluctanttrading.com/cdn/shop/articles/1260_relpepp_v_01Lf_pepper_Spoon_mm_flat_3_600x.jpg?v=1584559922" alt="Malabar Pepper">
                <h3>Malabar Pepper</h3>
                <p>From Kerala</p>
                <p>₹700 per kg</p>
                <button onclick="addToCart('Malabar Pepper',700)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://tse2.mm.bing.net/th/id/OIP.drraAa9RytsXkHYHUYdR6QHaE8?pid=Api&P=0&h=180" alt="Kashmiri Saffron">
                <h3>Kashmiri Saffron</h3>
                <p>From Jammu & Kashmir</p>
                <p>₹2500 per 10g</p>
                <button onclick="addToCart('Kashmiri Saffron',2500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://tse1.mm.bing.net/th/id/OIP.aq6DJRivTGyswUf7HdQ2QQHaHa?pid=Api&P=0&h=180" alt="Goa Cashew">
                <h3>Goa Cashew</h3>
                <p>From Goa</p>
                <p>₹900 per kg</p>
                <button onclick="addToCart('Goa Cashew',900)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://5.imimg.com/data5/SELLER/Default/2021/1/ZS/PN/QQ/78941050/nashik-grapes.jpg" alt="Nashik Grapes">
                <h3>Nashik Grapes</h3>
                <p>From Maharashtra</p>
                <p>₹150 per kg</p>
                <button onclick="addToCart('Nashik Grapes',150)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://tse1.mm.bing.net/th/id/OIP.Y3I4DXm5fjNDxDTwpcdV8gHaHo?pid=Api&P=0&h=180" alt="Coorg Orange">
                <h3>Coorg Orange</h3>
                <p>From Karnataka</p>
                <p>₹220 per dozen</p>
                <button onclick="addToCart('Coorg Orange',220)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="agriculture">
                <img src="https://tse2.mm.bing.net/th/id/OIP.TGsm-KBEXICdWggpuIy8PwHaEH?pid=Api&P=0&h=180" alt="Erode Turmeric">
                <h3>Erode Turmeric</h3>
                <p>From Tamil Nadu</p>
                <p>₹180 per kg</p>
                <button onclick="addToCart('Erode Turmeric',180)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <!-- Handicrafts -->
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse2.mm.bing.net/th/id/OIP.B1657r54H6k9cg0yarPDBQHaHa?pid=Api&P=0&h=180" alt="Kondapalli Toys">
                <h3>Kondapalli Toys</h3>
                <p>From Andhra Pradesh</p>
                <p>₹800</p>
                <button onclick="addToCart('Kondapalli Toys',800)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse4.mm.bing.net/th/id/OIP.qO1m8PAUDoxzBl2vlSKNmAHaFk?pid=Api&P=0&h=180" alt="Channapatna Toys">
                <h3>Channapatna Toys</h3>
                <p>From Karnataka</p>
                <p>₹650</p>
                <button onclick="addToCart('Channapatna Toys',650)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse4.mm.bing.net/th/id/OIP.gb28C1mDOL7sWorjEEqujAHaD4?pid=Api&P=0&h=180" alt="Pipili Applique Work">
                <h3>Pipili Applique Work</h3>
                <p>From Odisha</p>
                <p>₹1200</p>
                <button onclick="addToCart('Pipili Applique Work',1200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse2.mm.bing.net/th/id/OIP.9Xpy0ME1PMlOvJUPAHPALQHaC0?pid=Api&P=0&h=180" alt="Mysore Rosewood Inlay">
                <h3>Mysore Rosewood Inlay</h3>
                <p>From Karnataka</p>
                <p>₹3500</p>
                <button onclick="addToCart('Mysore Rosewood Inlay',3500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse2.mm.bing.net/th/id/OIP.CO5ueSWCrRTaSZrou5NI1AHaFj?pid=Api&P=0&h=180" alt="Bidriware">
                <h3>Bidriware</h3>
                <p>From Karnataka</p>
                <p>₹2000</p>
                <button onclick="addToCart('Bidriware',2000)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse2.mm.bing.net/th/id/OIP.u8M3XJlJmsjqHdO9inxzjwHaEK?pid=Api&P=0&h=180" alt="Jaipur Blue Pottery">
                <h3>Jaipur Blue Pottery</h3>
                <p>From Rajasthan</p>
                <p>₹1500</p>
                <button onclick="addToCart('Jaipur Blue Pottery',1500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse3.mm.bing.net/th/id/OIP.bEwIj-RoV1AIS9C7DENRUQHaKK?pid=Api&P=0&h=180" alt="Kashmir Pashmina Shawl">
                <h3>Kashmir Pashmina Shawl</h3>
                <p>From Jammu & Kashmir</p>
                <p>₹5500</p>
                <button onclick="addToCart('Kashmir Pashmina Shawl',5500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse3.mm.bing.net/th/id/OIP.KAQMEKZy9C1Dyj-TynCOSAHaKQ?pid=Api&P=0&h=180" alt="Moradabad Brass Work">
                <h3>Moradabad Brass Work</h3>
                <p>From Uttar Pradesh</p>
                <p>₹2200</p>
                <button onclick="addToCart('Moradabad Brass Work',2200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse3.mm.bing.net/th/id/OIP.MymnRy84SUR0kAyaHmJ86AHaE8?pid=Api&P=0&h=180" alt="Bankura Horse Terracotta">
                <h3>Bankura Horse Terracotta</h3>
                <p>From West Bengal</p>
                <p>₹900</p>
                <button onclick="addToCart('Bankura Horse Terracotta',900)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="handicrafts">
                <img src="https://tse1.mm.bing.net/th/id/OIP.S8BR3MyjxYmUg1e95m3NcQHaHa?pid=Api&P=0&h=180" alt="Aranmula Metal Mirror">
                <h3>Aranmula Metal Mirror</h3>
                <p>From Kerala</p>
                <p>₹4500</p>
                <button onclick="addToCart('Aranmula Metal Mirror',4500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <!-- Textiles -->
            <div class="product-card" data-category="textiles">
                <img src="https://tse3.mm.bing.net/th/id/OIP.erOnXfVur0adgOKfqgVw2wHaLH?r=0&cb=thfc1&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Kanchipuram Silk Saree">
                <h3>Kanchipuram Silk Saree</h3>
                <p>From Tamil Nadu</p>
                <p>₹5000</p>
                <button onclick="addToCart('Kanchipuram Silk Saree',5000)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="textiles">
                <img src="https://tse1.mm.bing.net/th/id/OIP.XXEtL3TIqB07MnQ9Isx59gHaEK?pid=Api&P=0&h=180" alt="Bandhani Fabric">
                <h3>Bandhani Fabric</h3>
                <p>From Gujarat</p>
                <p>₹900 per meter</p>
                <button onclick="addToCart('Bandhani Fabric',900)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="textiles">
                <img src="https://tse1.mm.bing.net/th/id/OIP.eseRXZjl0bvyz8hmbQ3bwgHaLH?pid=Api&P=0&h=180" alt="Paithani Saree">
                <h3>Paithani Saree</h3>
                <p>From Maharashtra</p>
                <p>₹6000</p>
                <button onclick="addToCart('Paithani Saree',6000)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="textiles">
                <img src="https://tse2.mm.bing.net/th/id/OIP.Xo-AJwtgMZJWJ_aGSCxzhgHaE8?pid=Api&P=0&h=180" alt="Kullu Shawl">
                <h3>Kullu Shawl</h3>
                <p>From Himachal Pradesh</p>
                <p>₹2500</p>
                <button onclick="addToCart('Kullu Shawl',2500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <!-- Food -->
            <div class="product-card" data-category="food">
                <img src="https://tse3.mm.bing.net/th/id/OIP.Vo2UupjtrVycQ9N93Mgu3QHaEj?pid=Api&P=0&h=180" alt="Darjeeling Tea">
                <h3>Darjeeling Tea</h3>
                <p>From West Bengal</p>
                <p>₹500 per 250g</p>
                <button onclick="addToCart('Darjeeling Tea',500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse2.mm.bing.net/th/id/OIP.Izp85vaX-Y2rafszM2L69AHaEK?pid=Api&P=0&h=180" alt="Hyderabadi Biryani">
                <h3>Hyderabadi Biryani</h3>
                <p>From Telangana</p>
                <p>₹350 per pack</p>
                <button onclick="addToCart('Hyderabadi Biryani',350)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse2.mm.bing.net/th/id/OIP.ppexz9X4_hkIryI8i2EVtQHaEK?pid=Api&P=0&h=180" alt="Banglar Rasgulla">
                <h3>Banglar Rasgulla</h3>
                <p>From West Bengal</p>
                <p>₹300 per kg</p>
                <button onclick="addToCart('Banglar Rasgulla',300)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse2.mm.bing.net/th/id/OIP.faXM0E-NfObeYR7dnbuNFwHaEK?pid=Api&P=0&h=180" alt="Tirupati Laddu">
                <h3>Tirupati Laddu</h3>
                <p>From Andhra Pradesh</p>
                <p>₹50 per piece</p>
                <button onclick="addToCart('Tirupati Laddu',50)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse4.mm.bing.net/th/id/OIP.iLOhxqGRnzElWNoBGsjy7AHaD2?pid=Api&P=0&h=180" alt="Agra Petha">
                <h3>Agra Petha</h3>
                <p>From Uttar Pradesh</p>
                <p>₹200 per box</p>
                <button onclick="addToCart('Agra Petha',200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse3.mm.bing.net/th/id/OIP.jgCQR4ZrfnCXQmdm0PxgBwHaEK?pid=Api&P=0&h=180" alt="Goan Bebinca">
                <h3>Goan Bebinca</h3>
                <p>From Goa</p>
                <p>₹400 per cake</p>
                <button onclick="addToCart('Goan Bebinca',400)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse3.mm.bing.net/th/id/OIP.JEAqOiJtHd6yTLTNTIWcggHaGA?pid=Api&P=0&h=180" alt="Mysore Pak">
                <h3>Mysore Pak</h3>
                <p>From Karnataka</p>
                <p>₹250 per box</p>
                <button onclick="addToCart('Mysore Pak',250)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse1.mm.bing.net/th/id/OIP.GVvNjV4R_EZnJt-TiYGzkQHaEK?pid=Api&P=0&h=180" alt="Kanchipuram Idli">
                <h3>Kanchipuram Idli</h3>
                <p>From Tamil Nadu</p>
                <p>₹150 per 4 pcs</p>
                <button onclick="addToCart('Kanchipuram Idli',150)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse1.mm.bing.net/th/id/OIP.8kEZUsN8qXDy44Kuc3q_SwHaD4?pid=Api&rs=1&c=1&qlt=95&w=220&h=115" alt="Arisa Pitha">
                <h3>Arisa Pitha</h3>
                <p>From Odisha</p>
                <p>₹200 per box</p>
                <button onclick="addToCart('Arisa Pitha',200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="food">
                <img src="https://tse1.mm.bing.net/th/id/OIP.f1ag9MjFDDsI88_r3eR3NAHaHa?pid=Api&P=0&h=180" alt="Mango Shrikhand">
                <h3>Mango Shrikhand</h3>
                <p>From Maharashtra</p>
                <p>₹180 per bowl</p>
                <button onclick="addToCart('Mango Shrikhand',180)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <!-- Manufactured Goods -->
            <div class="product-card" data-category="manufactured">
                <img src="https://tse3.mm.bing.net/th/id/OIP.X94oOpxIPm95xyyqHKyD9gHaHa?pid=Api&P=0&h=180" alt="Firozabad Glassware">
                <h3>Firozabad Glassware</h3>
                <p>From Uttar Pradesh</p>
                <p>₹1200</p>
                <button onclick="addToCart('Firozabad Glassware',1200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse4.mm.bing.net/th/id/OIP.U9J2ZwQSYL4BuQX8OZ7E_gHaDG?pid=Api&P=0&h=180" alt="Moradabad Metal Craft">
                <h3>Moradabad Metal Craft</h3>
                <p>From Uttar Pradesh</p>
                <p>₹2200</p>
                <button onclick="addToCart('Moradabad Metal Craft',2200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse4.mm.bing.net/th/id/OIP.c9iSRdma7LG-xOWwbV3rbgHaEK?pid=Api&P=0&h=180" alt="Alappuzha Coir">
                <h3>Alappuzha Coir</h3>
                <p>From Kerala</p>
                <p>₹600 per mat</p>
                <button onclick="addToCart('Alappuzha Coir',600)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse4.mm.bing.net/th/id/OIP.iWxC_1xI9Um1HzYF48w9MQHaHK?pid=Api&P=0&h=180" alt="Thanjavur Art Plate">
                <h3>Thanjavur Art Plate</h3>
                <p>From Tamil Nadu</p>
                <p>₹3500</p>
                <button onclick="addToCart('Thanjavur Art Plate',3500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse3.mm.bing.net/th/id/OIP.V6Hi8mdZlX9YN5KxLGwOugHaEw?pid=Api&P=0&h=180" alt="Aranmula Kannadi">
                <h3>Aranmula Kannadi (Metal Mirror)</h3>
                <p>From Kerala</p>
                <p>₹5000</p>
                <button onclick="addToCart('Aranmula Kannadi',5000)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse2.mm.bing.net/th/id/OIP.xhN2nUoQNqniykSmSR7W5gHaJT?pid=Api&P=0&h=180" alt="Kanchipuram Bronze Lamp">
                <h3>Kanchipuram Bronze Lamp</h3>
                <p>From Tamil Nadu</p>
                <p>₹2700</p>
                <button onclick="addToCart('Kanchipuram Bronze Lamp',2700)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse2.mm.bing.net/th/id/OIP.rtVld3PMRqnXUbLApCz_-AHaFc?pid=Api&P=0&h=180" alt="Khurja Pottery">
                <h3>Khurja Pottery</h3>
                <p>From Uttar Pradesh</p>
                <p>₹800</p>
                <button onclick="addToCart('Khurja Pottery',800)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse2.mm.bing.net/th/id/OIP.OFjO36XvQiyu07YuRqrFnQHaEK?pid=Api&P=0&h=180" alt="Channapatna Lacquer Ware">
                <h3>Channapatna Lacquer Ware</h3>
                <p>From Karnataka</p>
                <p>₹1500</p>
                <button onclick="addToCart('Channapatna Lacquer Ware',1500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse2.mm.bing.net/th/id/OIP.CVRPySbmefxv7anTbq_LhQHaEK?pid=Api&P=0&h=180" alt="Pandavapura Jaggery">
                <h3>Pandavapura Jaggery</h3>
                <p>From Karnataka</p>
                <p>₹120 per kg</p>
                <button onclick="addToCart('Pandavapura Jaggery',120)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="manufactured">
                <img src="https://tse4.mm.bing.net/th/id/OIP.VFVc7s9gXE62ArzaL-Jp7gHaF-?pid=Api&P=0&h=180" alt="Alleppey Wooden Boat">
                <h3>Alleppey Wooden Boat</h3>
                <p>From Kerala</p>
                <p>₹45000</p>
                <button onclick="addToCart('Alleppey Wooden Boat',45000)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <!-- Natural -->
            <div class="product-card" data-category="natural">
                <img src="https://tse3.mm.bing.net/th/id/OIP.YkTon38KRYsjqy2OUuiBlAHaJQ?pid=Api&P=0&h=180" alt="Neem Honey">
                <h3>Neem Honey</h3>
                <p>From Kerala</p>
                <p>₹450 per 500g</p>
                <button onclick="addToCart('Neem Honey',450)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://tse3.mm.bing.net/th/id/OIP.OcrspFGHLbAUOo9Mo30w8gHaHa?pid=Api&P=0&h=180" alt="Himalayan Pink Salt">
                <h3>Himalayan Pink Salt</h3>
                <p>From Uttarakhand</p>
                <p>₹200 per 500g</p>
                <button onclick="addToCart('Himalayan Pink Salt',200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://tse3.mm.bing.net/th/id/OIP.nGWV_f8CX-vpXgkj7EmbiQHaHa?pid=Api&P=0&h=180" alt="Himalayan Shilajit">
                <h3>Himalayan Shilajit</h3>
                <p>From Ladakh</p>
                <p>₹2500 per 20g</p>
                <button onclick="addToCart('Himalayan Shilajit',2500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://tse1.mm.bing.net/th/id/OIP.TXsRbq4u6rlwvvYh1ZbEJQHaHa?pid=Api&P=0&h=180" alt="Mysore Sandalwood">
                <h3>Mysore Sandalwood</h3>
                <p>From Karnataka</p>
                <p>₹5500 per kg</p>
                <button onclick="addToCart('Mysore Sandalwood',5500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://bhagwan-incense.com/wp-content/uploads/2024/02/Assam-Agarwood_2-600x900.jpg" alt="Assam Agarwood">
                <h3>Assam Agarwood</h3>
                <p>From Assam</p>
                <p>₹3500 per 50g</p>
                <button onclick="addToCart('Assam Agarwood',3500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://tse4.mm.bing.net/th/id/OIP.t5KgOixywFLP3OqBAJGxKAHaHb?pid=Api&P=0&h=180" alt="Bamboo Cane">
                <h3>Bamboo Cane</h3>
                <p>From North East India</p>
                <p>₹120 per piece</p>
                <button onclick="addToCart('Bamboo Cane',120)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://tse2.mm.bing.net/th/id/OIP.AveE4MFFvI4CM8ARVOmpNgHaMn?pid=Api&P=0&h=180" alt="Kerala Coconut Oil">
                <h3>Kerala Coconut Oil</h3>
                <p>From Kerala</p>
                <p>₹350 per liter</p>
                <button onclick="addToCart('Kerala Coconut Oil',350)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://tse4.mm.bing.net/th/id/OIP.e8xR1h5VmLKIPK1QMJ7fhgHaFj?pid=Api&P=0&h=180" alt="Sikkim Large Cardamom">
                <h3>Sikkim Large Cardamom</h3>
                <p>From Sikkim</p>
                <p>₹1200 per kg</p>
                <button onclick="addToCart('Sikkim Large Cardamom',1200)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://tse3.mm.bing.net/th/id/OIP.tIplW22QyEsrOFsEdLfsBwHaEw?pid=Api&P=0&h=180" alt="Kerala Ayurvedic Herbs">
                <h3>Kerala Ayurvedic Herbs</h3>
                <p>From Kerala</p>
                <p>₹800 per pack</p>
                <button onclick="addToCart('Kerala Ayurvedic Herbs',800)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <div class="product-card" data-category="natural">
                <img src="https://tse3.mm.bing.net/th/id/OIP.-tQvxIXGXBKha44UBUnvMwAAAA?pid=Api&P=0&h=180" alt="Madhya Pradesh Lac Resin">
                <h3>Madhya Pradesh Lac Resin</h3>
                <p>From Madhya Pradesh</p>
                <p>₹500 per 250g</p>
                <button onclick="addToCart('Madhya Pradesh Lac Resin',500)">Add to Cart</button>
                <button class="buy-now" data-id="123">Buy Now</button>
            </div>
            <!-- Dynamic products from admin -->
            <?php foreach ($products as $product): ?>
                <div class="product-card" data-category="<?php echo $categoryMap[$product['category']] ?? 'all'; ?>">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p>From <?php echo htmlspecialchars($product['zone']); ?></p>
                    <p>₹<?php echo htmlspecialchars($product['price'] ?? 'N/A'); ?></p>
                    <button onclick="addToCart('<?php echo addslashes($product['name']); ?>', <?php echo $product['price'] ?? 0; ?>, '<?php echo addslashes($product['image']); ?>')">Add to Cart</button>
                    <button class="buy-now" data-id="123">Buy Now</button>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <div style="padding: 100px; text-align: center;"></div>
    <div class="footer-slider">
        <img src="https://www.studyiq.com/articles/wp-content/uploads/2024/02/09180047/List-of-ig-tag-in-india-blog.png" alt="Image 1">
        <img src="https://tse3.mm.bing.net/th/id/OIP.AVI7GBXKLNN6DYTW5mSszwHaDw?pid=Api&P=0&h=180" alt="Image 2">
        <img src="https://tse3.mm.bing.net/th/id/OIP.o4Pq_W8UC2dqyAYsdZoewgHaEK?pid=Api&P=0&h=180" alt="Image 3">
        <img src="https://tse2.mm.bing.net/th/id/OIP.dgxzioF1xSxK0bZmED-LzAHaEK?pid=Api&P=0&h=180" alt="Image 4">
        <img src="https://tse3.mm.bing.net/th/id/OIP.XfhR_AF-uI8mZVtxHZGY8wHaDZ?pid=Api&P=0&h=180" alt="Image 5">
        <img src="https://in.thedollarbusiness.com/assets/magazines/thumb/45759_GI_1620.jpg" alt="Image 6">
        <img src="https://www.giheritage.com/uploads/website-mobile/slider/GI-HERITAGE.jpg" alt="Image 7">
        <img src="https://assets.telegraphindia.com/telegraph/2022/Feb/1644235480_lead-2.jpg" alt="Image 9">
        <img src="https://diligentias.com/wp-content/uploads/2019/08/GI-Tags.jpeg" alt="Image 10">
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r121/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.waves.min.js"></script>
    <script>
        VANTA.WAVES({
            el: "body",
            mouseControls: true,
            touchControls: true,
            gyroControls: false,
            minHeight: 200.00,
            minWidth: 200.00,
            scale: 1.00,
            scaleMobile: 1.00,
            color: 0x2196f3,
            shininess: 50.00,
            waveHeight: 20.00,
            waveSpeed: 0.2,
            zoom: 1.00,
            backgroundColor: 0xf5f5f5
        });

        // ------- Filter logic -------
        function filterProducts() {
            const sel = document.getElementById('categoryFilter');
            const value = sel.value.toLowerCase();
            const cards = document.querySelectorAll('#productGrid .product-card');

            cards.forEach(card => {
                const cat = (card.getAttribute('data-category') || '').toLowerCase();
                if (value === 'all' || cat === value) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        // Run once on load so current filter applies
        document.addEventListener('DOMContentLoaded', () => {
            filterProducts();

            // Attach Buy Now listeners (require login server-side)
            document.querySelectorAll('.buy-now').forEach(btn => {
                btn.addEventListener('click', function () {
                    const card = this.closest('.product-card');
                    const name = (card.querySelector('h3')?.textContent || '').trim();
                    const img = (card.querySelector('img')?.getAttribute('src') || '').trim();
                    const priceText = (Array.from(card.querySelectorAll('p')).map(p => p.textContent).join(' ') || '');
                    // Extract first number from text (₹ may be present)
                    const match = priceText.replace(/,/g,'').match(/(\d+(\.\d+)?)/);
                    const price = match ? match[1] : '0';

                    const url = 'index.php?action=buy_now'
                              + '&name=' + encodeURIComponent(name)
                              + '&price=' + encodeURIComponent(price)
                              + '&image=' + encodeURIComponent(img);
                    window.location.href = url;
                });
            });
        });

        // ------- Add to Cart (server-side session) -------
        function addToCart(name, price, image) {
            if (typeof image === 'undefined') image = '';
            const url = 'index.php?action=add_to_cart'
                      + '&name=' + encodeURIComponent(name)
                      + '&price=' + encodeURIComponent(price)
                      + '&image=' + encodeURIComponent(image || '');
            window.location.href = url;
        }
    </script>
    <footer>
        <div class="footer-container">
            <div class="footer-box">
                <h3>About Us</h3>
                <p>We are a team of dedicated developers helping businesses grow online with fast and responsive websites. Based in Gujarat, we specialize in tailor-made web solutions since 2020.</p>
            </div>
            <div class="footer-box">
                <h3>Contact</h3>
                <p>Mobile: +91-9724658937</p>
                <p>Email: info@itechunt.com</p>
            </div>
            <div class="footer-box">
                <h3>Developer</h3>
                <p>itech group</p>
            </div>
            <div class="footer-box">
                <h3>Location</h3>
                <p>VT PODDAR BCA COLLEGE, India</p>
            </div>
            <div class="footer-box">
                <h3>Account</h3>
                <p><a href="login.php">Login</a> / <a href="register.php">Register</a></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p id="footer-text">© 2025 Your Website | Designed by tech group</p>
        </div>
    </footer>
</body>
</html>