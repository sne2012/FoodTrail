<?php
session_start();
include "db.php";
include "auth.php";

$cid = cid();
if (!$cid) { header("Location: role_select.html"); exit; }

// Fetch user info
$stmt = $conn->prepare("SELECT username,email,phone,address,diet FROM customers WHERE id=?");
$stmt->bind_param("i",$cid);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch wishlist
$wishlist = $conn->query("SELECT d.id,d.name,d.image,d.price_full 
                          FROM wishlist w JOIN dishes d ON w.dish_id=d.id 
                          WHERE w.customer_id=$cid ORDER BY w.created_at DESC");

// Fetch cart (from session)
$cart = $_SESSION['cart'] ?? [];

// Fetch orders
$orders = $conn->query("SELECT * FROM orders WHERE customer_id=$cid ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Profile - FlavorFindr</title>
<link rel="stylesheet" href="style.css?v=5">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
:root{--accent:#4caf50;--card-bg:#fff;--card-shadow: rgba(0,0,0,0.08);}
body{font-family:'Poppins',sans-serif;margin:0;background:linear-gradient(135deg,#f8f9fa,#e9ecef);}
body.dark-mode{background:linear-gradient(135deg,#111,#1b1b1b);color:#f5f5f5;}

.page{max-width:1100px;margin:30px auto;padding:20px;}
h2{text-align:center;margin-bottom:20px;}

/* Tabs */
.tabs{display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin-bottom:20px;}
.tab{padding:12px 18px;font-weight:600;cursor:pointer;background:var(--card-bg);border-radius:12px;box-shadow:0 6px 20px var(--card-shadow);color:#333;text-decoration:none;}
.tab.active{background:var(--accent);color:#fff;}
body.dark-mode .tab{background:#232323;color:#ddd;}
body.dark-mode .tab.active{background:var(--accent);color:#fff;}

/* Sections */
.section{display:none;}
.section.active{display:block;}

/* Cards */
/* Advanced Personal Info Card */
.page {
  max-width: 1100px;
  margin: 30px auto;
  padding: 20px;
  padding-top: 60px; /* extra space from navbar */
}

.profile-card {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 25px;
  border-radius: 18px;
  margin-top: 20px;   /* push it further down */
  margin-bottom: 20px;
  background: linear-gradient(135deg,#ffffff,#f1f3f6);
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
  transition: transform 0.3s, box-shadow 0.3s;
}

body.dark-mode .profile-card {
  background: linear-gradient(135deg,#1e1e1e,#2b2b2b);
  box-shadow: 0 10px 25px rgba(0,0,0,0.6);
}

.profile-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.profile-info {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.profile-info p {
  margin: 0;
  font-size: 16px;
}

.profile-info p b {
  color: var(--accent);
}

.profile-avatar {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  background: #ccc;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 36px;
  color: #fff;
  flex-shrink: 0;
}
body.dark-mode .profile-avatar {
  background: #555;
}


/* Orders status flow */
.status-flow{display:flex;gap:12px;margin-top:10px;flex-wrap:wrap;}
.step{display:flex;flex-direction:column;align-items:center;font-size:12px;color:#777;}
.step .circle{width:24px;height:24px;border-radius:50%;border:2px solid #ccc;display:flex;align-items:center;justify-content:center;margin-bottom:4px;}
.step.active .circle{border-color:var(--accent);background:var(--accent);color:#fff;}
.step.cancelled .circle{border-color:red;color:red;}
body.dark-mode .step{color:#bbb;}
</style>
</head>
<body>

<header>
  <nav class="navbar">
    <div class="logo animated-logo"><i class="fas fa-utensils"></i> <span>FlavorFindr</span></div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="menu.php">Menu</a></li>
      <li><a href="orders.php">Orders</a></li>
      <?php if (!cid()): ?>
        <li><a href="role_select.html">Login</a></li>
      <?php else: ?>
        <li><a href="wishlist.php">Wishlist</a></li>
        <li><a href="cart.php">Cart</a></li>
      <?php endif; ?>
      <li><button id="theme-toggle"><i class="fas fa-moon"></i></button></li>
    </ul>
  </nav>
</header>

<div class="page">
  <h2>My Profile</h2>
<!-- Profile Info -->
 <div class="profile-card">
  <div class="profile-info">
    <p><b>Name:</b> <?=$user['username']?></p>
    <p><b>Email:</b> <?=$user['email']?></p>
    <p><b>Phone:</b> <?=$user['phone']?></p>
    <p><b>Address:</b> <?=$user['address']?></p>
    <p><b>Diet:</b> <?=$user['diet']?></p>
  </div>
  <div class="profile-avatar">
    <i class="fas fa-user"></i>
  </div>
</div>


  <!-- Orders -->
  <div id="orders" class="section">
    <?php if($orders->num_rows==0): ?>
      <div class="card">No orders yet.</div>
    <?php else: while($o=$orders->fetch_assoc()): 
      $delivery = $o['delivery_status'] ?? 'Placed';
      $steps = ["Placed","Preparing","Out for Delivery","Delivered"];
    ?>
      <div class="card">
        <div><b>Order #<?=$o['id']?></b> • <?=$o['created_at']?><br>
        Payment: <?=$o['payment_method']?> (<?=$o['status']?>)<br>
        Amount: ₹<?=$o['amount']?></div>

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
    <?php endwhile; endif; ?>
  </div>

  <!-- Wishlist -->
  <div id="wishlist" class="section">
    <?php if($wishlist->num_rows==0): ?>
      <div class="card">Your wishlist is empty.</div>
    <?php else: while($w=$wishlist->fetch_assoc()): ?>
      <div class="card">
        <div style="display:flex;align-items:center;gap:12px;">
          <img src="images/<?=$w['image']?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
          <div>
            <h3><?=$w['name']?></h3>
            <p>₹<?=$w['price_full']?></p>
          </div>
        </div>
      </div>
    <?php endwhile; endif; ?>
  </div>

  <!-- Cart -->
  <div id="cart" class="section">
    <?php if(empty($cart)): ?>
      <div class="card">Your cart is empty.</div>
    <?php else: foreach($cart as $c): ?>
      <div class="card">
        <div style="display:flex;align-items:center;gap:12px;">
          <img src="images/<?=$c['image']?>" style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
          <div>
            <h3><?=$c['name']?></h3>
            <p>Qty: <?=$c['qty']?> • ₹<?=$c['price']?></p>
          </div>
        </div>
      </div>
    <?php endforeach; endif; ?>
  </div>

</div>

<script>
// Tab switching
const tabs=document.querySelectorAll('.tab');
const sections=document.querySelectorAll('.section');
tabs.forEach(t=>t.addEventListener('click',()=>{
  tabs.forEach(x=>x.classList.remove('active'));
  t.classList.add('active');
  sections.forEach(s=>s.classList.remove('active'));
  document.getElementById(t.dataset.tab).classList.add('active');
}));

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

// Auto-refresh orders every 15 sec
setInterval(()=>{ 
  if(document.getElementById('orders').classList.contains('active')){
    location.reload();
  }
},15000);
</script>
</body>
</html>
<?php $conn->close(); ?>
