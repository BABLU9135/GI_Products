<?php
session_start();

// Initialize products and admin data if not set
if (!isset($_SESSION['giProducts'])) {
    $_SESSION['giProducts'] = [];
}
if (!isset($_SESSION['adminData'])) {
    $_SESSION['adminData'] = [
        "name" => "Admin",
        "email" => "admin@example.com"
    ];
}

$categories = ["Agriculture", "Handicraft", "Food", "Textile", "manufactured goods", "natural product"];
$theme = $_SESSION['theme'] ?? "light";

// Handle form submissions for add/update/delete products and settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $product = [
                    "name" => $_POST['pname'],
                    "category" => $_POST['pcategory'],
                    "zone" => $_POST['pzone'],
                    "image" => $_POST['pimage'],
                    "price" => (float)$_POST['pprice']
                ];
                $_SESSION['giProducts'][] = $product;
                break;
            case 'update':
                $index = $_POST['index'];
                $_SESSION['giProducts'][$index] = [
                    "name" => $_POST['pname'],
                    "category" => $_POST['pcategory'],
                    "zone" => $_POST['pzone'],
                    "image" => $_POST['pimage'],
                    "price" => (float)$_POST['pprice']
                ];
                break;
            case 'delete':
                $index = $_POST['index'];
                array_splice($_SESSION['giProducts'], $index, 1);
                break;
            case 'updateSettings':
                $_SESSION['adminData']['name'] = $_POST['aname'];
                $_SESSION['adminData']['email'] = $_POST['aemail'];
                // Password change logic can be added here if needed
                break;
        }
    }
    // Redirect to prevent form resubmission on refresh
    header("Location: admin.php?page=" . ($_GET['page'] ?? 'dashboard'));
    exit();
}

// Handle theme change via GET
if (isset($_GET['theme'])) {
    $_SESSION['theme'] = $_GET['theme'];
    header("Location: admin.php?page=" . ($_GET['page'] ?? 'dashboard'));
    exit();
}

$page = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>GI Tags Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeIn {
            animation: fadeIn 0.5s ease-out forwards;
        }
        .glassmorphism {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .dark-theme .glassmorphism {
            background: rgba(31, 41, 55, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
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
<body class="min-h-screen bg-gradient-to-br <?php echo $theme === 'light' ? 'from-gray-100 to-gray-200' : 'from-gray-800 to-gray-900'; ?> font-sans">
    <div class="flex">
        <!-- Sidebar -->
        <div class="fixed top-0 left-0 h-full w-64 <?php echo $theme === 'light' ? 'bg-blue-600' : 'bg-gray-800'; ?> text-white p-6 transition-colors duration-300 z-20">
            <h2 class="text-2xl font-bold text-center mb-8">🛍️ Admin Panel</h2>
            <nav class="space-y-2">
                <a href="?page=dashboard" class="block px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors <?php echo $page === 'dashboard' ? 'bg-blue-700' : ''; ?>">Dashboard</a>
                <a href="?page=products" class="block px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors <?php echo $page === 'products' ? 'bg-blue-700' : ''; ?>">GI Products</a>
                <a href="?page=reports" class="block px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors <?php echo $page === 'reports' ? 'bg-blue-700' : ''; ?>">Reports</a>
                <a href="?page=settings" class="block px-4 py-3 rounded-lg hover:bg-blue-700 transition-colors <?php echo $page === 'settings' ? 'bg-blue-700' : ''; ?>">Account Settings</a>
            </nav>
        </div>

        <!-- Header -->
        <div class="fixed top-0 left-64 right-0 h-16 <?php echo $theme === 'light' ? 'bg-blue-700' : 'bg-gray-900'; ?> text-white flex items-center justify-between px-6 z-10">
            <span class="text-xl font-semibold">GI Tags Admin Panel</span>
            <button onclick="window.location.href='logout.php'" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition-colors">Logout</button>
        </div>

        <!-- Content -->
        <div class="ml-64 pt-20 px-6 pb-6 flex-1">
            <?php
            switch ($page) {
                case 'products':
                    $is_update_mode = isset($_GET['edit']);
                    $edit_index = $is_update_mode ? (int)$_GET['edit'] : null;
                    $edit_product = $is_update_mode && isset($_SESSION['giProducts'][$edit_index]) ? $_SESSION['giProducts'][$edit_index] : null;
                    ?>
                    <div class="card glassmorphism rounded-2xl p-6 mb-6 animate-fadeIn hover-scale">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">GI Products</h2>
                        <form method="POST" action="?page=products" class="space-y-4">
                            <input type="hidden" name="action" value="<?php echo $is_update_mode ? 'update' : 'add'; ?>">
                            <?php if ($is_update_mode): ?>
                                <input type="hidden" name="index" value="<?php echo $edit_index; ?>">
                            <?php endif; ?>
                            <input type="text" name="pname" placeholder="Product Name" value="<?php echo htmlspecialchars($edit_product['name'] ?? ''); ?>" required
                                   class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                            <select name="pcategory" required class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo (isset($edit_product['category']) && $edit_product['category'] === $cat) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="text" name="pzone" placeholder="Zone/State" value="<?php echo htmlspecialchars($edit_product['zone'] ?? ''); ?>" required
                                   class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                            <input type="url" name="pimage" placeholder="Image Link (URL)" value="<?php echo htmlspecialchars($edit_product['image'] ?? ''); ?>" required
                                   class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                            <input type="number" step="0.01" name="pprice" placeholder="Price (in ₹)" value="<?php echo htmlspecialchars($edit_product['price'] ?? ''); ?>" required
                                   class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700 transition-colors"><?php echo $is_update_mode ? 'Update Product' : 'Add Product'; ?></button>
                        </form>

                        <div class="overflow-x-auto mt-6">
                            <table class="w-full border-separate border-spacing-y-2">
                                <thead>
                                    <tr class="text-sm uppercase <?php echo $theme === 'light' ? 'text-gray-600' : 'text-gray-300'; ?>">
                                        <th class="p-4 <?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?> rounded-l-lg">#</th>
                                        <th class="p-4 <?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?>">Name</th>
                                        <th class="p-4 <?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?>">Category</th>
                                        <th class="p-4 <?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?>">Zone</th>
                                        <th class="p-4 <?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?>">Image</th>
                                        <th class="p-4 <?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?>">Price</th>
                                        <th class="p-4 <?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?> rounded-r-lg">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($_SESSION['giProducts'])): ?>
                                        <?php foreach ($_SESSION['giProducts'] as $index => $p): ?>
                                            <tr class="<?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?> rounded-lg hover:bg-opacity-80 transition-colors">
                                                <td class="p-4 rounded-l-lg"><?php echo $index + 1; ?></td>
                                                <td class="p-4"><?php echo htmlspecialchars($p['name']); ?></td>
                                                <td class="p-4"><?php echo htmlspecialchars($p['category']); ?></td>
                                                <td class="p-4"><?php echo htmlspecialchars($p['zone']); ?></td>
                                                <td class="p-4">
                                                    <?php if (!empty($p['image'])): ?>
                                                        <img src="<?php echo htmlspecialchars($p['image']); ?>" class="max-w-[60px] max-h-[60px] rounded-md" alt="Product">
                                                    <?php endif; ?>
                                                </td>
                                                <td class="p-4"><?php echo number_format($p['price'], 2); ?></td>
                                                <td class="p-4 rounded-r-lg flex space-x-2">
                                                    <a href="?page=products&edit=<?php echo $index; ?>" class="bg-blue-500 text-white px-3 py-2 rounded-lg hover:bg-blue-600 transition-colors">Update</a>
                                                    <form method="POST" action="?page=products" class="inline">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="index" value="<?php echo $index; ?>">
                                                        <button type="submit" onclick="return confirm('Are you sure you want to delete this product?');" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 transition-colors">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="p-4 <?php echo $theme === 'light' ? 'bg-gray-50' : 'bg-gray-700'; ?> rounded-lg text-center">No products found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php
                    break;

                case 'reports':
                    ?>
                    <div class="card glassmorphism rounded-2xl p-6 mb-6 animate-fadeIn hover-scale">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Reports</h2>
                        <p class="text-gray-600 dark:text-gray-300">Quality inspection and sales reports will be shown here (Demo).</p>
                    </div>
                    <?php
                    break;

                case 'settings':
                    ?>
                    <div class="card glassmorphism rounded-2xl p-6 mb-6 animate-fadeIn hover-scale">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Account Settings</h2>
                        <form method="POST" action="?page=settings" class="space-y-4">
                            <input type="hidden" name="action" value="updateSettings">
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">Name:</label>
                                <input type="text" name="aname" value="<?php echo htmlspecialchars($_SESSION['adminData']['name']); ?>" required
                                       class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                            </div>
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">Email:</label>
                                <input type="email" name="aemail" value="<?php echo htmlspecialchars($_SESSION['adminData']['email']); ?>" required
                                       class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                            </div>
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 mb-1">New Password (optional):</label>
                                <input type="password" name="apassword" placeholder="New Password (optional)"
                                       class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                            </div>
                            <div>
                                <label for="themeSelect" class="block text-gray-700 dark:text-gray-300 mb-1">Theme:</label>
                                <select id="themeSelect" onchange="window.location.href='?page=settings&theme='+this.value"
                                        class="w-full p-3 border <?php echo $theme === 'light' ? 'border-gray-300' : 'border-gray-600'; ?> rounded-lg input-focus bg-transparent">
                                    <option value="light" <?php echo ($theme === "light") ? "selected" : ""; ?>>Light</option>
                                    <option value="dark" <?php echo ($theme === "dark") ? "selected" : ""; ?>>Dark</option>
                                </select>
                            </div>
                            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700 transition-colors">Update Settings</button>
                        </form>
                    </div>
                    <?php
                    break;

                case 'dashboard':
                default:
                    ?>
                    <div class="card glassmorphism rounded-2xl p-6 mb-6 animate-fadeIn hover-scale">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Welcome to GI Tags Admin Dashboard</h2>
                        <p class="text-gray-600 dark:text-gray-300">यह डैशबोर्ड GI टैग वाले प्रोडक्ट्स का प्रबंधन करने के लिए है।</p>
                    </div>
                    <div class="card glassmorphism rounded-2xl p-6 animate-fadeIn hover-scale">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Dashboard Overview</h2>
                        <p class="text-gray-600 dark:text-gray-300">Total GI Products: <span class="font-bold"><?php echo count($_SESSION['giProducts']); ?></span></p>
                        <p class="text-gray-600 dark:text-gray-300">Welcome, <span class="font-bold"><?php echo htmlspecialchars($_SESSION['adminData']['name']); ?></span></p>
                    </div>
                    <?php
                    break;
            }
            ?>
        </div>
    </div>
</body>
</html>