<?php
session_start();
if (isset($_POST['key']) && isset($_SESSION['cart'][$_POST['key']])) {
    unset($_SESSION['cart'][$_POST['key']]);
}
header("Location: cart.php");
exit;
