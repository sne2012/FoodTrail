<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        die("<script>alert('Passwords do not match!'); window.location='admin_register.html';</script>");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO admins (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>alert('Admin registered successfully! Please login.'); window.location='admin_login.html';</script>";
    } else {
        echo "<script>alert('Error: " . $stmt->error . "'); window.location='admin_register.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
