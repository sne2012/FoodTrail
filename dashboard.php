<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: login.html");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Dashboard - TasteTrail</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
  <div class="auth-container">
    <h2>👋 Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <p>Email: <?php echo $_SESSION['email'] ?? 'N/A'; ?></p>
    <p>View your orders, saved vendors and update profile (Coming Soon!)</p>
    <a href="index.php" class="green-link">← Back to Home</a>
  </div>
</body>
</html>
