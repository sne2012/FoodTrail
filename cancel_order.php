<?php
session_start();
include "db.php";
include "auth.php";

$cid = cid();
$id = (int)($_POST['id'] ?? 0);

if ($id && $cid) {
    // 1. Update order status if still Placed
    $stmt = $conn->prepare("UPDATE orders SET delivery_status='Cancelled', status='failed' 
                            WHERE id=? AND customer_id=? AND delivery_status='Placed'");
    $stmt->bind_param("ii", $id, $cid);
    $stmt->execute();
    $success = $stmt->affected_rows > 0;
    $stmt->close();

    if ($success) {
        // 2. Fetch all items to notify vendors
        $items = $conn->query("
    SELECT oi.id, oi.dish_name, d.vendor_id 
    FROM order_items oi
    JOIN dishes d ON oi.dish_id = d.id
    WHERE oi.order_id = $id
");


        while ($item = $items->fetch_assoc()) {
            $vendor_id = $item['vendor_id'];
            $dish_name = $item['dish_name'];
            $message = "Customer cancelled order #$id (Dish: $dish_name)";

            // 3. Insert notification for the vendor
            $stmt2 = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
            $stmt2->bind_param("is", $vendor_id, $message);
            $stmt2->execute();
            $stmt2->close();
        }

        // Optional: Notify the customer
        $cust_msg = "You cancelled order #$id successfully";
        $stmt3 = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
        $stmt3->bind_param("is", $cid, $cust_msg);
        $stmt3->execute();
        $stmt3->close();
    }
}

header("Location: orders.php");
exit;
?>
