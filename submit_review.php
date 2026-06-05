<?php
session_start();
include "db.php";

// 1️⃣ Ensure user is logged in
if(!isset($_SESSION['user_id'])){
    die("You must be logged in to submit a review.");
}

$customer_id = $_SESSION['user_id'];

// 2️⃣ Get and sanitize POST data
$dish_id = isset($_POST['dish_id']) ? (int)$_POST['dish_id'] : 0;
$rating  = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

// 3️⃣ Validate rating
if($rating < 1 || $rating > 5){
    die("Invalid rating. Please select 1 to 5 stars.");
}

// 4️⃣ Validate comment (optional: limit length)
if(empty($comment)){
    die("Please write a review before submitting.");
}
if(strlen($comment) > 1000){
    die("Review is too long. Maximum 1000 characters allowed.");
}

// 5️⃣ Check if dish exists
$stmt = $conn->prepare("SELECT id FROM dishes WHERE id=? AND availability='1'");
$stmt->bind_param("i", $dish_id);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows === 0){
    $stmt->close();
    die("Invalid dish.");
}
$stmt->close();

// 6️⃣ Optional: prevent user from submitting multiple reviews on same dish
$stmt = $conn->prepare("SELECT id FROM reviews WHERE customer_id=? AND dish_id=?");
$stmt->bind_param("ii", $customer_id, $dish_id);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows > 0){
    $stmt->close();
    die("You have already reviewed this dish.");
}
$stmt->close();

// 7️⃣ Insert review
$stmt = $conn->prepare("INSERT INTO reviews (customer_id, dish_id, rating, comment) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiis", $customer_id, $dish_id, $rating, $comment);
$stmt->execute();
$stmt->close();

// 8️⃣ Redirect back to dish page
header("Location: dish.php?id=$dish_id");
exit;
?>
