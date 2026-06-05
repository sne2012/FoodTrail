<?php
session_start();
include "db.php";

// Vendor login check
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.html");
    exit;
}

$vendor_id = $_SESSION['vendor_id'];

// Get POST data
$review_id = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
$dish_id   = isset($_POST['dish_id']) ? (int)$_POST['dish_id'] : 0;
$reply     = isset($_POST['reply']) ? trim($_POST['reply']) : '';

if ($review_id && $dish_id && $reply !== '') {
    // Ensure vendor owns the dish
    $check = $conn->prepare("SELECT id FROM dishes WHERE id=? AND vendor_id=?");
    $check->bind_param("ii", $dish_id, $vendor_id);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        // Update vendor reply
        $stmt = $conn->prepare("UPDATE reviews SET vendor_reply=? WHERE id=? AND dish_id=?");
        $stmt->bind_param("sii", $reply, $review_id, $dish_id);
        $stmt->execute();
    }
}

// Redirect back
header("Location: vendor_dish_reviews.php?dish_id=$dish_id");
exit;
?>
