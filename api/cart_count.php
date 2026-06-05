<?php
session_start();
header('Content-Type: application/json');

$count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) {
        $count += $c['qty'];
    }
}

echo json_encode(["count"=>$count]);
