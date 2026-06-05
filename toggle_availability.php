<?php
session_start();
include 'db.php';

if (!isset($_SESSION['vendor_id'])) {
    die("Unauthorized");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && is_numeric($_POST['id'])) {
    $dish_id   = intval($_POST['id']);
    $vendor_id = $_SESSION['vendor_id'];

    // Update only if this dish belongs to this vendor
    $stmt = $conn->prepare("UPDATE dishes SET availability = IF(availability=1, 0, 1) WHERE id = ? AND vendor_id = ?");
    $stmt->bind_param("ii", $dish_id, $vendor_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo "success";
    } else {
        echo "failed";
    }
} else {
    echo "invalid";
}
?>
