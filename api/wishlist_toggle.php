<?php
session_start();
include "../db.php";
include "../auth.php";

header('Content-Type: application/json');

$cid = cid();
if (!$cid) {
    echo json_encode([
        "status" => "error",
        "message" => "Please login to use wishlist.",
        "redirect" => "role_select.html"
    ]);
    exit;
}

$dish_id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($dish_id <= 0) {
    echo json_encode(["status"=>"error","message"=>"Invalid dish."]);
    exit;
}

// Check if dish already in wishlist
$q = $conn->prepare("SELECT id FROM wishlist WHERE customer_id=? AND dish_id=?");
$q->bind_param("ii", $cid, $dish_id);
$q->execute();
$q->store_result();

if ($q->num_rows > 0) {
    // Already exists → remove
    $q->close();
    $del = $conn->prepare("DELETE FROM wishlist WHERE customer_id=? AND dish_id=?");
    $del->bind_param("ii", $cid, $dish_id);
    $del->execute();
    $del->close();
    echo json_encode(["status"=>"success","action"=>"removed"]);
} else {
    $q->close();
    $ins = $conn->prepare("INSERT INTO wishlist (customer_id,dish_id) VALUES (?,?)");
    $ins->bind_param("ii", $cid, $dish_id);
    $ins->execute();
    $ins->close();
    echo json_encode(["status"=>"success","action"=>"added"]);
}
