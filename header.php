<?php

$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;


$wish_count = 0;
if (cid()) {
    $cid = cid();
    $q = $conn->prepare("SELECT COUNT(*) FROM wishlist WHERE customer_id=?");
    $q->bind_param("i", $cid);
    $q->execute();
    $q->bind_result($wish_count);
    $q->fetch();
    $q->close();
}
?>
<nav style="background:#333;padding:12px;display:flex;justify-content:space-between;align-items:center;">
  <div>
    <a href="index.php" style="color:#fff;margin-right:15px;"> Home</a>
    <a href="menu.php" style="color:#fff;margin-right:15px;"> Menu</a>
  </div>
  <div>
    <a href="wishlist.php" style="color:#fff;margin-right:15px;"> Wishlist (<?= $wish_count ?>)</a>
    <a href="cart.php" style="color:#fff;">🛒 Cart (<?= $cart_count ?>)</a>
  </div>
</nav>
