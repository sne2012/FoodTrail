<?php
session_start();
include "../db.php";
include "../auth.php";

header('Content-Type: application/json');

if (!cid()) {
    echo json_encode(["status"=>"error","message"=>"Please login to add to cart.","redirect"=>"role_select.html"]);
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$variant = $_POST['variant'] ?? 'full';
$qty = max(1, (int)($_POST['qty'] ?? 1));

if ($id <= 0) {
    echo json_encode(["status"=>"error","message"=>"Invalid dish."]);
    exit;
}

// ✅ Fetch dish with image also
$stmt = $conn->prepare("SELECT id,name,price_full,price_half,image FROM dishes WHERE id=? AND availability='1'");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$dish = $res->fetch_assoc();
$stmt->close();

if (!$dish) {
    echo json_encode(["status"=>"error","message"=>"Dish not available."]);
    exit;
}

// Price choose
if ($variant === 'half' && !empty($dish['price_half'])) {
    $price = (float)$dish['price_half'];
    $variant = 'half';
} else {
    $price = (float)$dish['price_full'];
    $variant = 'full';
}

// Initialize cart session
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Key: dishId + variant
$key = $id."_".$variant;

if (isset($_SESSION['cart'][$key])) {
    $_SESSION['cart'][$key]['qty'] += $qty;
} else {
    $_SESSION['cart'][$key] = [
        "id" => $dish['id'],
        "name" => $dish['name'],
        "variant" => $variant,
        "price" => $price,
        "qty" => $qty,
        "image" => $dish['image']   // ✅ ab image bhi save hoga
    ];
}

echo json_encode(["status"=>"success","message"=>"Added to cart."]);
