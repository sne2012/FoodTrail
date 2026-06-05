<?php
session_start();
include "db.php";
include "auth.php";

$cart = $_SESSION['cart'] ?? [];

// Update qty handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $key = $_POST['key'] ?? '';
    if (isset($_SESSION['cart'][$key])) {
        if ($_POST['action'] === 'increase') {
            $_SESSION['cart'][$key]['qty']++;
        } elseif ($_POST['action'] === 'decrease' && $_SESSION['cart'][$key]['qty'] > 1) {
            $_SESSION['cart'][$key]['qty']--;
        } elseif ($_POST['action'] === 'remove') {
            unset($_SESSION['cart'][$key]);
        }
    }
    header("Location: cart.php");
    exit;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>My Cart - FlavorFindr</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
/* --- same styling as you gave --- */
:root{
  --bg:#f0f2f5;
  --text:#2c3e50;
  --card:rgba(255,255,255,0.65);
  --accent:#27ae60;
  --muted:#666;
  --blur:20px;
}
body.dark{--bg:#0f0f0f;--text:#eee;--card:rgba(30,30,30,0.65);--muted:#aaa;--accent:#27ae60;--blur:20px;}
body{font-family:'Segoe UI',sans-serif;background:var(--bg);color:var(--text);margin:0;padding:0;transition:.3s;}
header{display:flex;justify-content:space-between;align-items:center;padding:12px 24px;background:var(--card);backdrop-filter: blur(var(--blur));-webkit-backdrop-filter: blur(var(--blur));border-radius:0 0 16px 16px;box-shadow:0 4px 12px rgba(0,0,0,.15);}
.theme-btn{background:transparent;border:none;font-size:18px;cursor:pointer;color:var(--text);}
.page{max-width:1100px;margin:30px auto;padding:20px;}
h2{font-size:28px;margin-bottom:20px;text-align:center;color:var(--text);}
a.back{color:var(--accent);text-decoration:none;font-weight:600;}
a.back:hover{text-decoration:underline;}
.cart-grid{display:grid;grid-template-columns:2fr 1fr;gap:25px;}
.cart-items{background:var(--card);border-radius:20px;padding:20px;backdrop-filter: blur(var(--blur));-webkit-backdrop-filter: blur(var(--blur));box-shadow:0 6px 20px rgba(0,0,0,.15);}
.cart-item{display:flex;align-items:center;gap:18px;border-bottom:1px solid rgba(0,0,0,.1);padding:14px 0;}
.cart-item:last-child{border:none;}
.cart-item img{width:90px;height:90px;object-fit:cover;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,.2);}
.cart-info{flex:1;}
.cart-info h3{margin:0;font-size:18px;color:var(--text);}
.cart-info p{margin:5px 0;color:var(--muted);font-size:15px;}
.qty-box{margin-top:6px;}
.qty-form{display:inline-flex;align-items:center;gap:6px;}
.qty-btn{background:var(--accent);color:#fff;border:none;padding:4px 8px;border-radius:6px;cursor:pointer;}
.qty-num{min-width:24px;text-align:center;font-weight:600;}
.cart-actions{text-align:right;}
.btn{padding:8px 14px;border:none;border-radius:10px;cursor:pointer;font-weight:600;font-size:14px;transition:.3s;}
.btn-danger{background:#e74c3c;color:#fff;}
.btn-danger:hover{background:#c0392b;}
.summary{background:var(--card);border-radius:20px;padding:20px;backdrop-filter: blur(var(--blur));-webkit-backdrop-filter: blur(var(--blur));box-shadow:0 6px 20px rgba(0,0,0,.15);height:fit-content;}
.summary h3{margin-top:0;color:var(--text);}
.total-line{display:flex;justify-content:space-between;margin:12px 0;font-size:16px;font-weight:600;color:var(--text);}
.btn-checkout{background:var(--accent);color:#fff;width:100%;margin-top:15px;padding:12px;border-radius:12px;font-size:16px;box-shadow:0 6px 14px rgba(39,174,96,.3);transition:.3s;}
.btn-checkout:hover{background:#219150;}
.empty{text-align:center;color:var(--muted);padding:40px;}
</style>
</head>
<body>
<header>
  <a href="menu.php" class="back"><i class="fa fa-arrow-left"></i> Continue Shopping</a>
  <button id="themeToggle" class="theme-btn"><i class="fa fa-moon"></i></button>
</header>

<div class="page">
    <h2>🛒 My Cart</h2>
    <div class="cart-grid">
      <div class="cart-items">
      <?php if ($cart): 
          $grand=0;
          foreach($cart as $k=>$c):
              $sub = $c['price'] * $c['qty'];
              $grand += $sub;
      ?>
          <div class="cart-item">
              <div class="cart-info">
                  <h3><?= htmlspecialchars($c['name']) ?> (<?= ucfirst($c['variant']) ?>)</h3>
                  <p>₹<?= number_format($c['price'],2) ?> × <?= $c['qty'] ?> = <b>₹<?= number_format($sub,2) ?></b></p>
                  <div class="qty-box">
                    <form method="post" class="qty-form">
                      <input type="hidden" name="key" value="<?= htmlspecialchars($k) ?>">
                      <button type="submit" name="action" value="decrease" class="qty-btn">-</button>
                      <span class="qty-num"><?= $c['qty'] ?></span>
                      <button type="submit" name="action" value="increase" class="qty-btn">+</button>
                    </form>
                  </div>
              </div>
              <div class="cart-actions">
                <form method="post">
                    <input type="hidden" name="key" value="<?= htmlspecialchars($k) ?>">
                    <button type="submit" name="action" value="remove" class="btn btn-danger"><i class="fa fa-trash"></i></button>
                </form>
              </div>
          </div>
      <?php endforeach; ?>
      </div>

      <div class="summary">
        <h3>Order Summary</h3>
        <div class="total-line">
          <span>Total</span>
          <span>₹<?= number_format($grand,2) ?></span>
        </div>
        <a href="checkout.php"><button class="btn-checkout"><i class="fa fa-credit-card"></i> Proceed to Checkout</button></a>
      </div>

      <?php else: ?>
        <div class="cart-items empty">
          <p>Your cart is empty.</p>
        </div>
      <?php endif; ?>
    </div>
</div>

<script>
const toggle=document.getElementById('themeToggle');
const body=document.body;
if(localStorage.getItem("theme")==="dark"){body.classList.add("dark");toggle.innerHTML='<i class="fa fa-sun"></i>';}
toggle.addEventListener("click",()=>{body.classList.toggle("dark");
 if(body.classList.contains("dark")){localStorage.setItem("theme","dark");toggle.innerHTML='<i class="fa fa-sun"></i>';}
 else{localStorage.setItem("theme","light");toggle.innerHTML='<i class="fa fa-moon"></i>';}});

</script>
</body>
</html>
