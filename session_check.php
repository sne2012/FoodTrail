<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

$response = ["loggedIn" => false];

if (isset($_SESSION['email'])) {
    $response["loggedIn"] = true;
    $response["username"] = $_SESSION['username'];
}

header('Content-Type: application/json');
echo json_encode($response);
?>
