<?php
session_start();
include "db.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $conn->query("DELETE FROM customers WHERE id = $id");
}

header("Location: manage_customers.php");
exit;
