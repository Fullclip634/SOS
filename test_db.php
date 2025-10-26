<?php
require_once 'includes/config.php';
require_once BASE_PATH . 'includes/db.php';

// Test database connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get a sample product
$query = "SELECT * FROM Products LIMIT 1";
$result = $conn->query($query);
$product = $result->fetch_assoc();

echo "Database Connection: OK\n";
echo "Sample Product:\n";
print_r($product);

// Check if the image file exists
$image_path = BASE_PATH . 'assets/images/Screenshot 2025-03-29 130912.png';
echo "\nImage file exists: " . (file_exists($image_path) ? 'Yes' : 'No') . "\n";
echo "Image path: " . $image_path . "\n";
?> 


<form class="search-form d-none d-lg-block">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Search products...">
                </form>
                