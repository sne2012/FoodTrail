<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name     = $_POST["name"];
    $email    = $_POST["email"];
    $phone    = $_POST["phone"];
    $address  = $_POST["address"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // Handle vendor photo
    $photo_name = $_FILES["photo"]["name"];
    $tmp_name   = $_FILES["photo"]["tmp_name"];
    $target     = "images/" . uniqid() . "_" . basename($photo_name);
    move_uploaded_file($tmp_name, $target);

    $stmt = $conn->prepare("INSERT INTO vendors (name, email, phone, address, password, photo) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $phone, $address, $password, $target);

    if ($stmt->execute()) {
        echo "<script>alert('Vendor registered successfully!'); window.location.href='vendor_login.html';</script>";
    } else {
        echo "<script>alert('Error: Email may already exist!'); window.location.href='vendor_register.html';</script>";
    }
}
?>
