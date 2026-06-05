<?php
session_start();
include "db.php";

// Check if vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.html");
    exit();
}

   
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

$vendor_id    = $_SESSION['vendor_id'];
$name         = trim($_POST['name']);
$description  = trim($_POST['description']);
$price_full   = floatval($_POST['price_full']);
$price_half   = floatval($_POST['price_half']);
$quantity     = trim($_POST['quantity']);
$diet_type    = trim($_POST['diet_type']);
$cuisine      = trim($_POST['cuisine']);
$prep_time    = trim($_POST['prep_time']);
$category     = trim($_POST['category']);

// Validate essential fields
if (empty($name) || empty($description) || $price_full <= 0 || $price_half <= 0) {
    die("❌ Invalid input data.");
}

// Handle image upload
if (!isset($_FILES['image']) || $_FILES['image']['error'] != UPLOAD_ERR_OK) {
    die("❌ Image upload error.");
}

$image        = $_FILES['image']['name'];
$tmp_name     = $_FILES['image']['tmp_name'];
$ext          = strtolower(pathinfo($image, PATHINFO_EXTENSION));
$allowed_exts = ['jpg', 'jpeg', 'png', 'webp'];

if (!in_array($ext, $allowed_exts)) {
    die("❌ Invalid image format. Only JPG, JPEG, PNG, WEBP allowed.");
}

$new_filename = uniqid("dish_", true) . "." . $ext;
$upload_path  = "images/" . $new_filename;

if (!move_uploaded_file($tmp_name, $upload_path)) {
    die("❌ Failed to save uploaded image.");
}

// Insert dish into database
$stmt = $conn->prepare("INSERT INTO dishes 
    (vendor_id, name, description, price_full, price_half, quantity, diet_type, cuisine, category, image, prep_time, created_at, availability) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 1)");

$stmt->bind_param(
    "issddssssss",
    $vendor_id,
    $name,
    $description,
    $price_full,
    $price_half,
    $quantity,
    $diet_type,
    $cuisine,
    $category,
    $new_filename,
    $prep_time
);

if ($stmt->execute()) {
    header("Location: vendor_dashboard.php?dish_added=1");
    exit();
} else {
    echo "<h3 style='color:red;text-align:center;'>❌ Error adding dish. Please try again.</h3>";
}
?>
