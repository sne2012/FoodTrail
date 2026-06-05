<?php
session_start();
include 'db.php';

if(!isset($_SESSION['vendor_id'])) die("Unauthorized");

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['id'], $_POST['action'])){
    $item_id = intval($_POST['id']);
    $action = $_POST['action'] === 'accepted' ? 'Accepted' : 'Rejected';

    // check if this item belongs to this vendor
    $stmt = $conn->prepare("
        UPDATE order_items oi
        JOIN dishes d ON oi.dish_id=d.id
        SET oi.status=?
        WHERE oi.id=? AND d.vendor_id=?
    ");
    $stmt->bind_param("sii",$action,$item_id,$_SESSION['vendor_id']);
    if($stmt->execute() && $stmt->affected_rows>0){
        echo "success";
    } else echo "failed";
    $stmt->close();
} else echo "invalid";
?>
