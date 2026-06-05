<?php
session_start();
include "db.php";

if(!isset($_SESSION['vendor_id'])){
    echo json_encode(['success'=>false,'message'=>'Not authorized']);
    exit;
}

$vid = $_SESSION['vendor_id'];
$order_id = $_POST['order_id'] ?? 0;
$new_status = $_POST['status'] ?? '';

$valid_status = ["Placed","Preparing","Out for Delivery","Delivered"];
if(!in_array($new_status,$valid_status)){
    echo json_encode(['success'=>false,'message'=>'Invalid status']);
    exit;
}

// Verify this order belongs to vendor
$stmt = $conn->prepare("
    SELECT o.payment_method 
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN dishes d ON oi.dish_id = d.id
    WHERE o.id=? AND d.vendor_id=?
    LIMIT 1
");
$stmt->bind_param("ii",$order_id,$vid);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows==0){
    echo json_encode(['success'=>false,'message'=>'Not your order']);
    exit;
}
$row = $res->fetch_assoc();
$payment_method = $row['payment_method'];
$stmt->close();

// Update delivery status
$update = $conn->prepare("UPDATE orders SET delivery_status=? WHERE id=?");
$update->bind_param("si",$new_status,$order_id);
$success = $update->execute();
$update->close();

// ✅ Agar COD hai aur status Delivered hua → payment status paid
if($success && $new_status === 'Delivered' && $payment_method === 'COD'){
    $conn->query("UPDATE orders SET status='paid' WHERE id=$order_id");
}

if($success){
    echo json_encode(['success'=>true,'message'=>"Order updated to $new_status"]);
}else{
    echo json_encode(['success'=>false,'message'=>'Failed to update']);
}

$conn->close();
?>
