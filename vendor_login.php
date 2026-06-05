<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM vendors WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $vendor = $res->fetch_assoc();
        if (password_verify($password, $vendor['password'])) {
            $_SESSION['vendor_id'] = $vendor['id'];
            $_SESSION['vendor_name'] = $vendor['username'];
            header("Location: vendor_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid password'); window.location.href='vendor_login.html';</script>";
        }
    } else {
        echo "<script>alert('Email not found'); window.location.href='vendor_login.html';</script>";
    }
}
?>


