<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username_email = mysqli_real_escape_string($conn, $_POST['username_email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check username OR email
    $sql = "SELECT * FROM admins WHERE username='$username_email' OR email='$username_email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_name'] = $row['username'];
            $_SESSION['is_admin'] = true; // ✅ Required for dashboard
            header("Location: admin_dashboard.php");
            exit;
        } else {
            echo "<script>alert('Invalid Password!'); window.location='admin_login.html';</script>";
        }
    } else {
        echo "<script>alert('Admin not found!'); window.location='admin_login.html';</script>";
    }
}
?>
