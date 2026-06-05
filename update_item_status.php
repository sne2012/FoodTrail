<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if(!isset($_POST['item_id'], $_POST['status'])) {
    exit(json_encode(['success'=>false,'message'=>'Invalid request']));
}

$item_id = (int)$_POST['item_id'];
$status = $_POST['status'];

// Only allow valid statuses
$allowed_status = ['Pending','Accepted','Rejected'];
if(!in_array($status, $allowed_status)){
    exit(json_encode(['success'=>false,'message'=>'Invalid status']));
}

// Get order & dish info
$stmt = $conn->prepare("SELECT order_id, dish_name FROM order_items WHERE id=?");
$stmt->bind_param("i",$item_id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
$stmt->close();

$order_id = $item['order_id'];
$dish_name = $item['dish_name'];

// Get customer ID
$stmt2 = $conn->prepare("SELECT customer_id FROM orders WHERE id=?");
$stmt2->bind_param("i",$order_id);
$stmt2->execute();
$order = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

$customer_id = $order['customer_id'];

// Update item status
$stmt3 = $conn->prepare("UPDATE order_items SET status=? WHERE id=?");
$stmt3->bind_param("si",$status,$item_id);
$success = $stmt3->execute();
$stmt3->close();

// Notification message
$message = $success ? "Item '".htmlspecialchars($dish_name, ENT_QUOTES)."' status updated to $status" : "Failed to update status";

// Optional: Insert into notifications table for the customer
// Optional: Insert into notifications table for the customer
if($success && $status !== 'Pending'){
    $stmt4 = $conn->prepare("INSERT INTO notifications (user_id,message) VALUES (?,?)");
    $stmt4->bind_param("is",$customer_id,$message);
    $stmt4->execute();
    $stmt4->close();
}


// Return JSON
echo json_encode([
    'success'=>$success,
    'item_id'=>$item_id,
    'status'=>$status,
    'message'=>$message
]);
?>
