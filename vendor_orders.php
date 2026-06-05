<?php
session_start();
include 'db.php';
if(!isset($_SESSION['vendor_id'])) { 
    header("Location: vendor_login.html"); 
    exit; 
}

$vid = $_SESSION['vendor_id'];

// Fetch all orders containing this vendor's dishes
$stmt = $conn->prepare("
    SELECT o.id AS order_id, o.customer_id, o.amount, o.payment_method, o.status AS payment_status, 
           o.delivery_status, o.created_at, oi.id AS item_id, oi.dish_id, oi.dish_name, oi.variant, oi.qty, oi.price, oi.status AS item_status
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN dishes d ON oi.dish_id = d.id
    WHERE d.vendor_id = ?
    ORDER BY o.created_at DESC
");


$stmt->bind_param("i", $vid);
$stmt->execute();
$result = $stmt->get_result();

// Group orders by order_id
$orders = [];
while($row = $result->fetch_assoc()){
    $oid = $row['order_id'];
    if(!isset($orders[$oid])){
        $orders[$oid] = [
            'order_id'=>$row['order_id'],
            'customer_id'=>$row['customer_id'],
            'amount'=>$row['amount'],
            'payment_method'=>$row['payment_method'],
            'payment_status'=>$row['payment_status'],
            'delivery_status'=>$row['delivery_status'],
            'created_at'=>$row['created_at'],
            'items'=>[]
        ];
    }
    $orders[$oid]['items'][] = [
        'item_id'=>$row['item_id'],
        'dish_id'=>$row['dish_id'],
        'dish_name'=>$row['dish_name'],
        'variant'=>$row['variant'],
        'qty'=>$row['qty'],
        'price'=>$row['price'],
        'status'=>$row['item_status']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Vendor Orders - TasteTrail</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="vendor_style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{ --accent:#4caf50; --card-bg:#fff; --card-shadow: rgba(0,0,0,0.08);}
body{font-family:'Poppins',sans-serif;margin:0;background:linear-gradient(135deg,#f8f9fa,#e9ecef);}
body.dark-mode{background:linear-gradient(135deg,#111,#1b1b1b);color:#f5f5f5;}

/* Page wrapper */
.page{max-width:1100px; margin:0 auto; padding:20px; padding-top:100px;}
h2{text-align:center; margin-bottom:20px;color:#333;}
body.dark-mode h2{color:#f5f5f5;}

/* Order Card */
.order-card{background:var(--card-bg); border-radius:16px; padding:25px; margin-bottom:25px; box-shadow:0 8px 25px var(--card-shadow); transition: transform 0.3s, box-shadow 0.3s;}
.order-card:hover{transform:translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.12);}
body.dark-mode .order-card{background:#232323; box-shadow:0 6px 20px rgba(0,0,0,0.6);}

/* Order Header */
.order-header{display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap;}
.order-info{font-size:14px;color:#444;}
body.dark-mode .order-info{color:#ddd;}
.order-info b{font-size:16px; color:#333;}
body.dark-mode .order-info b{color:#f5f5f5;}

/* Badges */
.badge{padding:4px 10px;border-radius:6px;font-size:12px;font-weight:600;color:#fff;display:inline-block;margin-top:4px;}
.badge.paid{background:#27ae60;}
.badge.pending{background:#f39c12;}
.badge.failed{background:#e74c3c;}
.badge.accepted{background:#27ae60;}
.badge.rejected{background:#e74c3c;}

/* Items */
.items{margin:16px 0;}
.item{display:flex;flex-direction:column; margin-bottom:12px;}
.item span{font-size:14px;color:#555;}
body.dark-mode .item span{color:#ccc;}

/* Inline notification under each dish */
.item-notification{
    font-size:13px;
    color:#e74c3c;
    margin-top:4px;
    font-weight:500;
    animation: fadeIn 0.4s ease;
}
@keyframes fadeIn {
    0% {opacity:0; transform:translateY(-5px);}
    100% {opacity:1; transform:translateY(0);}
}

/* Status flow tracker */
.status-flow{display:flex;justify-content:space-between;position:relative;margin:18px 0;}
.status-flow::before{content:"";position:absolute;top:50%;left:0;right:0;height:4px;background:#ddd;transform:translateY(-50%);border-radius:4px;}
.step{position:relative;z-index:2;width:25%;text-align:center;font-size:12px;color:#777;}
.step .circle{width:28px;height:28px;border-radius:50%;background:#ccc;margin:0 auto 6px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:14px;}
.active .circle{background:var(--accent);}
.active span{font-weight:600;color:var(--accent);}
.cancelled .circle{background:#e74c3c;}
/* Navbar, Page, Order Card, etc. */
.navbar {position: absolute; top:0; width:100%; padding:1rem 2rem; display:flex; justify-content:space-between; align-items:center; background: rgba(255,255,255,0.08); backdrop-filter: blur(12px); z-index:10; border-bottom:1px solid rgba(255,255,255,0.2);}
.navbar .logo{font-size:22px;font-weight:600;color:var(--accent);}
.navbar .nav-links{list-style:none; display:flex; gap:14px;margin:0;padding:0;}
.navbar .nav-links li a, .navbar .nav-links li button{color:#333; text-decoration:none; padding:6px 12px; border-radius:6px; border:none; background:none; cursor:pointer;}
.navbar .nav-links li a.active{color:var(--accent); font-weight:600;}
body.dark-mode .navbar{background:#222;}
body.dark-mode .nav-links li a, body.dark-mode .nav-links li button{color:#ddd;}
.cancelled span{color:#e74c3c;}

/* Buttons */
.status-btn{padding:8px 14px;border:none;border-radius:8px;font-size:13px;cursor:pointer;margin-top:6px;}
.status-accepted{background:#27ae60;color:#fff;}
.status-rejected{background:#e74c3c;color:#fff;}
.status-pending{background:#f39c12;color:#fff;}
</style>
</head>
<body>
    <header>
  <nav class="navbar">
    <div class="logo animated-logo"><i class="fas fa-utensils"></i> <span>FlavorFindr</span></div>
    <ul class="nav-links">
      <li><a href="vendor_dashboard.php">Dashboard</a></li>
      <li><a href="manage_customers.php">customers</a></li>
      <li><a href="manage_vendors.php">Vendors</a></li>
       <a href="logout.php" class="text-danger">Logout</a>
      <li><button id="theme-toggle"><i class="fas fa-moon"></i></button></li>
    </ul>
  </nav>
</header>

<div class="page">
<h2>Vendor Orders</h2>

<?php if(empty($orders)): ?>
    <p style="text-align:center;color:#777;">No orders yet.</p>
<?php else: ?>
    <?php foreach($orders as $o): ?>
    <div class="order-card">
        <div class="order-header">
            <div class="order-info">
                <b>Order #<?=$o['order_id']?></b> • <?=date("d M Y, h:i A", strtotime($o['created_at']))?><br>
                Payment: <?= htmlspecialchars($o['payment_method'] ?? 'N/A') ?> 
<span class="badge <?=strtolower($o['payment_status'])?>">
  <?=ucfirst($o['payment_status'])?>
</span><br>

                Total: <b>₹<?=$o['amount']?></b>
            </div>
        </div>

        <div class="items">
            <?php foreach($o['items'] as $it): ?>
                <div class="item">
                    <span><?=$it['dish_name']?> (<?=$it['variant']?>) × <?=$it['qty']?> = ₹<?= $it['price'] * $it['qty'] ?></span>
                    <?php if($it['status']=='Pending'): ?>
                        <div>
                            <button class="status-btn status-accepted" onclick="updateStatus(<?=$it['item_id']?>,'Accepted',this)">Accept</button>
                            <button class="status-btn status-rejected" onclick="updateStatus(<?=$it['item_id']?>,'Rejected',this)">Reject</button>
                        </div>
                    <?php else: ?>
                        <span class="badge <?=strtolower($it['status'])?>"><?=$it['status']?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Delivery status tracker -->
        <?php 
        $steps = ["Placed","Preparing","Out for Delivery","Delivered"];
        $deliveryIndex = array_search($o['delivery_status'],$steps);
        ?>
        <!-- Delivery status tracker -->
<?php 
$steps = ["Placed","Preparing","Out for Delivery","Delivered"];
?>
<div class="status-flow">
    <?php foreach($steps as $s): 
        $stepIndex = array_search($s,$steps);
        $active = ($stepIndex <= array_search($o['delivery_status'],$steps));
    ?>
    <div class="step <?=$o['delivery_status']=='Cancelled'?'cancelled':($active?'active':'')?>" 
         onclick="vendorUpdateDelivery(<?=$o['order_id']?>,'<?=$s?>')" 
         style="cursor:pointer;">
        <div class="circle"><i class="fa fa-check"></i></div>
        <span><?=$s?></span>
    </div>
    <?php endforeach; ?>
</div>


    </div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<script>
function updateStatus(itemId, status, btn){
    fetch('update_item_status.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'item_id=' + itemId + '&status=' + status
    })
    .then(res => res.json())
    .then(data => {
        if(data.success){
            const parent = btn.parentElement;
            parent.innerHTML = `<span class="badge ${status.toLowerCase()}">${status}</span>`;
            let notif = document.createElement('div');
            notif.className = 'item-notification';
            notif.innerText = data.message;
            parent.parentElement.appendChild(notif);
            setTimeout(()=> notif.remove(), 5000);
        } else {
            alert(data.message || 'Failed to update status');
        }
    })
    .catch(err => alert('Error: ' + err));
}
function vendorUpdateDelivery(orderId, status){
    if(!confirm("Update order to '"+status+"'?")) return;
    
    fetch('update_delivery_status.php',{
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:'order_id='+orderId+'&status='+status
    })
    .then(res=>res.json())
    .then(data=>{
        if(data.success){
            // Update the UI immediately
            const steps = document.querySelectorAll('.order-card[data-order="'+orderId+'"] .status-flow .step');
            steps.forEach(step=>{
                const stepName = step.querySelector('span').innerText;
                if(stepName===status || steps.indexOf(step) < steps.indexOf(status)){
                    step.classList.add('active');
                } else {
                    step.classList.remove('active');
                }
            });
            alert(data.message);
            // Optional: reload page to sync with all items
            // location.reload();
        }else{
            alert(data.message || 'Failed to update');
        }
    })
    .catch(err=>alert('Error: '+err));
}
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

</script>

</body>
</html>
<?php $conn->close(); ?>
