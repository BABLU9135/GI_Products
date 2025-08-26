<?php
session_start();

// 🔒 Restrict access to logged-in users
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$userEmail = $_SESSION['user_email']; // Get logged-in user's email

// 🟡 Create profile data storage per user
if (!isset($_SESSION['profiles'][$userEmail])) {
    $_SESSION['profiles'][$userEmail] = [
        'name' => 'User',
        'email' => $userEmail,
        'address' => '123, Main Street',
        'phone' => '123-456-7890'
    ];
}

// ✅ Handle profile update (on form submit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['profiles'][$userEmail]['name'] = $_POST['name'] ?? $_SESSION['profiles'][$userEmail]['name'];
    $_SESSION['profiles'][$userEmail]['email'] = $_POST['email'] ?? $_SESSION['profiles'][$userEmail]['email'];
    $_SESSION['profiles'][$userEmail]['address'] = $_POST['address'] ?? $_SESSION['profiles'][$userEmail]['address'];
    $_SESSION['profiles'][$userEmail]['phone'] = $_POST['phone'] ?? $_SESSION['profiles'][$userEmail]['phone'];

    header('Location: profile.php');
    exit;
}

// 📦 Load current user's profile
$profileData = $_SESSION['profiles'][$userEmail];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - GI Stores</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.5s ease-out forwards;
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
<body class="bg-gradient-to-br from-gray-100 to-gray-200 min-h-screen flex items-center justify-center p-4 sm:p-8">
    <div class="profile-container glassmorphism rounded-2xl shadow-2xl max-w-lg w-full p-8 animate-fadeInUp hover-scale">
        <h2 class="text-3xl font-bold text-gray-800 text-center mb-6">🛍️ User Profile</h2>

        <form method="POST" action="profile.php">
            <!-- 🔎 Display Mode -->
            <div id="display-profile">
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Name:</label>
                        <p class="text-gray-800"><?php echo htmlspecialchars($profileData['name']); ?></p>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Email:</label>
                        <p class="text-gray-800"><?php echo htmlspecialchars($profileData['email']); ?></p>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Address:</label>
                        <p class="text-gray-800"><?php echo htmlspecialchars($profileData['address']); ?></p>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Phone:</label>
                        <p class="text-gray-800"><?php echo htmlspecialchars($profileData['phone']); ?></p>
                    </div>
                </div>
                <div class="action-buttons flex justify-center space-x-4 mt-6">
                    <button type="button" id="editBtn" onclick="toggleEditMode()" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors">Edit Profile</button>
                    <a href="index.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors">Go to Home</a>
                    <a href="logout.php" class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition-colors">Logout</a>
                </div>
            </div>

            <!-- ✍️ Edit Mode -->
            <div id="edit-profile" class="edit-mode hidden">
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-gray-700 font-medium mb-1">Name:</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($profileData['name']); ?>" required
                               class="w-full p-3 border border-gray-300 rounded-lg input-focus bg-transparent">
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700 font-medium mb-1">Email:</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($profileData['email']); ?>" required
                               class="w-full p-3 border border-gray-300 rounded-lg input-focus bg-transparent">
                    </div>
                    <div>
                        <label for="address" class="block text-gray-700 font-medium mb-1">Address:</label>
                        <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($profileData['address']); ?>"
                               class="w-full p-3 border border-gray-300 rounded-lg input-focus bg-transparent">
                    </div>
                    <div>
                        <label for="phone" class="block text-gray-700 font-medium mb-1">Phone:</label>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($profileData['phone']); ?>"
                               class="w-full p-3 border border-gray-300 rounded-lg input-focus bg-transparent">
                    </div>
                </div>
                <div class="action-buttons flex justify-center space-x-4 mt-6">
                    <button type="submit" id="saveBtn" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition-colors">Save Changes</button>
                    <button type="button" id="cancelBtn" onclick="toggleEditMode()" class="bg-red-500 text-white px-6 py-3 rounded-lg hover:bg-red-600 transition-colors">Cancel</button>
                    <a href="index.php" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 transition-colors">Go to Home</a>
                </div>
            </div>
        </form>
    </div>

    <script>
        function toggleEditMode() {
            const displayDiv = document.getElementById('display-profile');
            const editDiv = document.getElementById('edit-profile');
            if (displayDiv.classList.contains('hidden')) {
                displayDiv.classList.remove('hidden');
                editDiv.classList.add('hidden');
            } else {
                displayDiv.classList.add('hidden');
                editDiv.classList.remove('hidden');
            }
        }
    </script>
</body>
</html>