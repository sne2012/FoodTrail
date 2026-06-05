<?php
session_start();
include "db.php";
include "auth.php";
$cid = cid();  // get customer id first
if (!$cid) { 
    header("Location: role_select.html"); 
    exit; 
}

// Fetch all orders for this customer
$stmt = $conn->prepare("SELECT * FROM orders WHERE customer_id=? ORDER BY created_at DESC");
$stmt->bind_param("i", $cid);
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Orders - FlavorFindr</title>
<link rel="stylesheet" href="style.css?v=5">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{ --accent:#4caf50; --card-bg:#fff; --card-shadow: rgba(0,0,0,0.08);}
body{font-family:'Poppins',sans-serif;margin:0;background:linear-gradient(135deg,#f8f9fa,#e9ecef);}
body.dark-mode{background:linear-gradient(135deg,#111,#1b1b1b);color:#f5f5f5;}

/* Navbar, Page, Order Card, etc. */
.navbar {position: absolute; top:0; width:100%; padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); z-index:10; border-bottom:1px solid rgba(255,255,255,0.2);}
.navbar .logo{font-size:22px;font-weight:600;color:var(--accent);}
.navbar .nav-links{list-style:none; display:flex; gap:14px;margin:0;padding:0;}
.navbar .nav-links li a, .navbar .nav-links li button{color:#333; text-decoration:none; padding:6px 12px; border-radius:6px; border:none; background:none; cursor:pointer;}
.navbar .nav-links li a.active{color:var(--accent); font-weight:600;}
body.dark-mode .navbar{background:#222;}
body.dark-mode .nav-links li a, body.dark-mode .nav-links li button{color:#ddd;}

.page {max-width:1100px; margin:0 auto; padding:20px; padding-top:100px;}
h2{margin-bottom:20px;text-align:center;color:#333;}
body.dark-mode h2{color:#f5f5f5;}

.order-card {background: var(--card-bg); border-radius:16px; padding:25px; margin-bottom:25px; box-shadow:0 8px 25px var(--card-shadow); transition: transform 0.3s, box-shadow 0.3s;}
.order-card:hover {transform: translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.12);}
body.dark-mode .order-card{background:#232323; box-shadow:0 6px 20px rgba(0,0,0,0.6);}
.order-header{display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;}
.order-info{font-size:14px;color:#444;}
body.dark-mode .order-info{color:#ddd;}

.badge{padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600;color:#fff;display:inline-block;margin-top:4px;}
.badge.paid{background:#27ae60;}
.badge.pending{background:#f39c12;}
.badge.failed{background:#e74c3c;}

.items{margin:16px 0;}
.item{display:flex;flex-direction:column; margin-bottom:12px;}
.item span{font-size:14px;color:#555;}
body.dark-mode .item span{color:#ccc;}

/* INLINE NOTIFICATION UNDER EACH DISH */
.item-notification{
    font-size:13px;
    color:#e74c3c;
    margin-top:4px;
    font-weight:500;
}

.status-flow{display:flex;justify-content:space-between;position:relative;margin:18px 0;}
.status-flow::before{content:"";position:absolute;top:50%;left:0;right:0;height:4px;background:#ddd;transform:translateY(-50%);border-radius:4px;}
.step{position:relative;z-index:2;width:25%;text-align:center;font-size:12px;color:#777;}
.step .circle{width:28px;height:28px;border-radius:50%;background:#ccc;margin:0 auto 6px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;}
.active .circle{background:var(--accent);}
.active span{font-weight:600;color:var(--accent);}
.cancelled .circle{background:#e74c3c;}
.cancelled span{color:#e74c3c;}

.btn-cancel{padding:8px 14px;background:#e74c3c;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:13px;}
.btn-cancel:hover{background:#c0392b;}
</style>
</head>
<body>

<header>
  <nav class="navbar">
    <div class="logo animated-logo"><i class="fas fa-utensils"></i> <span>FlavorFindr</span></div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="cart.php">cart</a></li>
      <li><a href="menu.php">Menu</a></li>
      <li><a href="wishlist.php">wishlist</a></li>
      <li><a href="profile.php">Profile</a></li>
      <li><button id="theme-toggle"><i class="fas fa-moon"></i></button></li>
    </ul>
  </nav>
</header>

<div class="page">
  <h2>My Orders</h2>

  <?php if($orders->num_rows==0): ?>
    <p style="text-align:center;color:#777;">No orders yet.</p>
  <?php else: ?>
    <?php while($o=$orders->fetch_assoc()): 
      $delivery = $o['delivery_status'] ?? 'Placed';
      $steps = ["Placed","Preparing","Out for Delivery","Delivered"];
      $oid = $o['id'];

      // fetch items of this order
      $items = $conn->query("SELECT id, dish_name, variant, qty, price 
                             FROM order_items 
                             WHERE order_id=$oid");
    ?>
    <div class="order-card">
      <div class="order-header">
        <div class="order-info">
          <b>Order #<?=$o['id']?></b> • <?=date("d M Y, h:i A", strtotime($o['created_at']))?><br>
          Payment: <?=$o['payment_method']?> 
          <span class="badge <?=$o['status']?>"><?=$o['status']?></span><br>
          Total: <b>₹<?=$o['amount']?></b>
        </div>
        <?php if($delivery=="Placed"): ?>
          <form method="post" action="cancel_order.php">
            <input type="hidden" name="id" value="<?=$o['id']?>">
            <button type="submit" class="btn-cancel">Cancel Order</button>
          </form>
        <?php endif; ?>
      </div>

      <!-- Items -->
      <div class="items">
        <?php while($it=$items->fetch_assoc()): ?>
          <div class="item">
            <span>
              <?=$it['dish_name']?> (<?=$it['variant']?>) × <?=$it['qty']?> = 
              ₹<?=$it['price'] * $it['qty']?>
            </span>
            <?php
              // Fetch latest notification for this dish
              $item_notif = $conn->prepare("SELECT message FROM notifications WHERE user_id=? AND message LIKE CONCAT('%',?,'%') ORDER BY created_at DESC LIMIT 1");
              $item_notif->bind_param("is",$cid,$it['dish_name']);
              $item_notif->execute();
              $notif_res = $item_notif->get_result();
              if($notif_res->num_rows>0){
                  $n = $notif_res->fetch_assoc();
                  echo '<div class="item-notification">'.htmlspecialchars($n['message']).'</div>';
              }
              $item_notif->close();
            ?>
          </div>
        <?php endwhile; ?>
      </div>

      <!-- Status tracker -->
      <div class="status-flow">
        <?php foreach($steps as $s): 
          $active = ($s==$delivery || array_search($s,$steps) <= array_search($delivery,$steps));
        ?>
        <div class="step <?=$delivery=='Cancelled'?'cancelled':($active?'active':'')?>"><div class="circle"><i class="fa fa-check"></i></div><span><?=$s?></span></div>
        <?php endforeach; ?>
        <?php if($delivery=="Cancelled"): ?>
          <div class="step cancelled"><div class="circle"><i class="fa fa-times"></i></div><span>Cancelled</span></div>
        <?php endif; ?>
      </div>
    </div>
    <?php endwhile; ?>
  <?php endif; ?>
</div>

<script>
// Theme toggle
const themeBtn=document.getElementById('theme-toggle'); 
const themeIcon=themeBtn.querySelector('i');
const savedTheme=localStorage.getItem('theme')||'light';
if(savedTheme==='dark'){document.body.classList.add('dark-mode'); themeIcon.classList.replace('fa-moon','fa-sun');}
themeBtn.addEventListener('click',()=>{
  document.body.classList.toggle('dark-mode'); 
  if(document.body.classList.contains('dark-mode')){ 
    themeIcon.classList.replace('fa-moon','fa-sun'); 
    localStorage.setItem('theme','dark');
  }else{ 
    themeIcon.classList.replace('fa-sun','fa-moon'); 
    localStorage.setItem('theme','light'); 
  }
});

// Auto refresh every 15s for live updates
setInterval(()=>{ location.reload(); },15000);
</script>

</body>
</html>
<?php $conn->close(); ?>
