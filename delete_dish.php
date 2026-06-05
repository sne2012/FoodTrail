<?php
session_start();
include 'db.php';

if (!isset($_SESSION['vendor_id'])) {
    die("Unauthorized access");
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request");
}

$dish_id   = intval($_GET['id']);
$vendor_id = $_SESSION['vendor_id'];

// Verify dish ownership
$stmt = $conn->prepare("DELETE FROM dishes WHERE id = ? AND vendor_id = ?");
$stmt->bind_param("ii", $dish_id, $vendor_id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    header("Location: vendor_dashboard.php?delete_success=1");
} else {
    header("Location: vendor_dashboard.php?delete_error=1");
}
exit();
?>
