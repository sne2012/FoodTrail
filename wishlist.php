<?php
session_start();
include "db.php";
include "auth.php";

$cid = cid();
if (!$cid) {
    header("Location: role_select.html");
    exit;
}

$stmt = $conn->prepare("SELECT d.id, d.name, d.image, d.price_full 
                        FROM wishlist w 
                        JOIN dishes d ON w.dish_id = d.id 
                        WHERE w.customer_id=? 
                        ORDER BY w.created_at DESC");
$stmt->bind_param("i", $cid);
$stmt->execute();
$res = $stmt->get_result();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>My Wishlist - FlavorFindr</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{
  --bg:#f0f2f5;
  --text:#2c3e50;
  --card:rgba(255,255,255,0.7);
  --accent:#27ae60;
  --muted:#555;
  --blur:18px;
}
body.dark{
  --bg:#0f0f0f;
  --text:#eee;
  --card:rgba(30,30,30,0.7);
  --muted:#aaa;
}
body{
  background:var(--bg);
  color:var(--text);
  font-family:'Segoe UI',sans-serif;
  margin:0;
  transition:.3s;
}
header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  padding:12px 24px;
  background:var(--card);
  backdrop-filter: blur(var(--blur));
  -webkit-backdrop-filter: blur(var(--blur));
  border-radius:0 0 16px 16px;
  box-shadow:0 4px 12px rgba(0,0,0,.15);
}
.theme-btn{
  background:transparent;
  border:none;
  font-size:18px;
  cursor:pointer;
  color:var(--text);
}
.page{max-width:1100px;margin:30px auto;padding:20px;}
h2{text-align:center;font-size:28px;margin-bottom:24px;color:var(--text);}
.grid{
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 20px;
  justify-items: center; /* cards center me rahe */
}
.card{
  width: 200px;   /* fixed width */
  max-width: 100%;
}
.card img{
  height: 150px; /* thoda chhota image */
}

.card{
  background:var(--card);
  backdrop-filter: blur(var(--blur));
  -webkit-backdrop-filter: blur(var(--blur));
  border-radius:16px;
  padding:14px;
  box-shadow:0 6px 20px rgba(0,0,0,.12);
  transition:transform .25s, box-shadow .25s;
  text-align:center;
}
.card:hover{
  transform:translateY(-6px) scale(1.02);
  box-shadow:0 12px 28px rgba(0,0,0,.25);
}
.card img{
  width:100%;
  border-radius:12px;
  height:200px;
  object-fit:cover;
  margin-bottom:10px;
  box-shadow:0 4px 12px rgba(0,0,0,.2);
}
.card h3{margin:8px 0 4px;font-size:18px;color:var(--text);font-weight:600;}
.card p{color:var(--muted);margin:0 0 10px;font-size:14px;}
.actions{
  display:flex;
  justify-content:center;
  gap:10px;
}
.btn{
  padding:7px 12px;
  border:none;
  border-radius:8px;
  cursor:pointer;
  font-weight:600;
  font-size:13px;
  transition:.25s;
}
.btn-cart{background:var(--accent);color:#fff;box-shadow:0 4px 12px rgba(39,174,96,.35);}
.btn-cart:hover{background:#219150;}
.btn-remove{background:#eee;color:#333;}
body.dark .btn-remove{background:#333;color:#eee;}

</style>
</head>
<body>
<header>
  <a href="menu.php" style="color:var(--text);text-decoration:none;font-weight:600;"><i class="fa fa-arrow-left"></i> Back</a>
  <button id="themeToggle" class="theme-btn"><i class="fa fa-moon"></i></button>
</header>

<div class="page">
  <h2>My Wishlist</h2>
  <?php if ($res->num_rows==0): ?>
    <p style="text-align:center;color:var(--muted);">No items in your wishlist yet.</p>
  <?php else: ?>
    <div class="grid">
    <?php while($r=$res->fetch_assoc()): ?>
      <div class="card">
        <img src="images/<?= htmlspecialchars($r['image']) ?>" alt="<?= htmlspecialchars($r['name']) ?>">
        <h3><?= htmlspecialchars($r['name']) ?></h3>
        <p>₹<?= htmlspecialchars($r['price_full']) ?></p>
        <div class="actions">
          <button class="btn btn-cart" onclick="addToCart(<?= $r['id'] ?>)"><i class="fa fa-cart-plus"></i> Add</button>
          <button class="btn btn-remove" onclick="toggleWish(<?= $r['id'] ?>)">❌ Remove</button>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
  <?php endif; ?>
</div>

<script>
const toggle=document.getElementById('themeToggle');
const body=document.body;
if(localStorage.getItem("theme")==="dark"){body.classList.add("dark");toggle.innerHTML='<i class="fa fa-sun"></i>';}
toggle.addEventListener("click",()=>{body.classList.toggle("dark");
 if(body.classList.contains("dark")){localStorage.setItem("theme","dark");toggle.innerHTML='<i class="fa fa-sun"></i>';}
 else{localStorage.setItem("theme","light");toggle.innerHTML='<i class="fa fa-moon"></i>';}});

function addToCart(id){
  fetch('api/cart_add.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'id='+id+'&variant=full&qty=1'})
  .then(r=>r.json()).then(d=>{if(d.status==='success') alert('Added to cart!'); else alert(d.message);});
}
function toggleWish(id){
  fetch('api/wishlist_toggle.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'id='+id})
  .then(r=>r.json()).then(d=>{if(d.status==='success') location.reload(); else alert(d.message);});
}
</script>
</body>
</html>
<?php $stmt->close(); ?>
