<?php 
session_start();
include "db.php";

/* ------------------ helpers ------------------ */
function cid() {
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
}

function esc($s=''){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

/* ------------------ fetch dishes ------------------ */
$sql = "SELECT * FROM dishes WHERE availability = '1' ORDER BY created_at DESC";
$res = $conn->query($sql);
// Fetch average ratings for all dishes
$ratings = [];
$ratingRes = $conn->query("SELECT dish_id, AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews GROUP BY dish_id");
while($r = $ratingRes->fetch_assoc()){
    $ratings[$r['dish_id']] = [
        'avg' => round($r['avg_rating'],1),
        'count' => $r['total_reviews']
    ];
}


/* ------------------ collect unique categories & cuisines ------------------ */
$cats = [];
$cuisines = [];
if ($res && $res->num_rows) {
  while ($r = $res->fetch_assoc()) {
    $c = trim($r['category'] ?? '') ?: 'Others';
    if (!in_array($c, $cats, true)) $cats[] = $c;

    $cu = trim($r['cuisine'] ?? '') ?: 'General';
    if (!in_array($cu, $cuisines, true)) $cuisines[] = $cu;
  }
  $res = $conn->query($sql); // reset pointer
}

/* ------------------ prefetch wishlist ids for user ------------------ */
$wishIds = [];
if (cid()) {
  $cid = cid();
  if ($wq = $conn->prepare("SELECT dish_id FROM wishlist WHERE customer_id=?")) {
    $wq->bind_param("i",$cid);
    $wq->execute();
    $wres = $wq->get_result();
    while($row=$wres->fetch_assoc()) $wishIds[] = (int)$row['dish_id'];
    $wq->close();
  }
}

/* ------------------ fetch slider dishes for hero ------------------ */
$slider_res = $conn->query("SELECT id,name,image FROM dishes WHERE availability='1' ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Menu - FlavorFindr</title>
<link rel="stylesheet" href="style.css?v=5">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
:root{ --accent:#4caf50; --card-bg:#fff; --card-shadow: rgba(0,0,0,0.08); }
body { font-family: 'Poppins', sans-serif; margin:0; background:linear-gradient(135deg,#f8f9fa,#e9ecef); }
body.dark-mode { background:linear-gradient(135deg,#111,#1b1b1b); color:#f5f5f5; }

/* Hero Slider */
.hero-banner { position:relative; height:260px; overflow:hidden; border-bottom-left-radius:16px; border-bottom-right-radius:16px; margin:18px auto 14px; max-width:1300px; box-shadow:0 8px 30px rgba(0,0,0,0.12);}
.hero-banner .slide { position:absolute; top:0; left:0; width:100%; height:100%; background-size:cover; background-position:center; transition:opacity 1s; opacity:0; }
.hero-banner .slide.active { opacity:1; }
.hero-banner .overlay { position:absolute; inset:0; background:linear-gradient(180deg,rgba(0,0,0,0.25),rgba(0,0,0,0.45)); }
.hero-banner .content { position:relative; z-index:2; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; color:#fff; text-align:center; padding:20px;}
.hero-banner h1{ margin:0;font-size:32px;text-shadow:0 6px 18px rgba(0,0,0,0.45); }

/* Toolbar */
.toolbar { display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between; margin:18px 0 8px; }
.search-bar { flex:1; display:flex; max-width:640px; }
.search-bar input { flex:1; padding:10px 14px; border:1px solid #ccc; border-radius:8px 0 0 8px; outline:none; background:#fff; }
.search-bar button { padding:10px 14px; border:none; background:var(--accent); color:#fff; border-radius:0 8px 8px 0; cursor:pointer; }
.filters select, .filters button { padding:8px 12px; border-radius:8px; border:1px solid #ccc; cursor:pointer; margin-right:6px; background:#fff; }
body.dark-mode .search-bar input, body.dark-mode .filters select, body.dark-mode .filters button { background:#222; color:#ddd; border-color:#333; }
#filterVeg.active { background:var(--accent); color:#fff; }

/* Grid */
main.wrap {
    padding: 0 16px; /* 16px on left and right; adjust as needed */
    max-width: 1300px; /* optional, keeps content centered on large screens */
    margin: 0 auto;
}
.grid { display:grid; gap:20px; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:20px; margin-top:6px; }
@media(min-width:992px){ .grid { grid-template-columns: repeat(4,1fr);} }
.card { background:var(--card-bg); border-radius:12px; overflow:hidden; box-shadow:0 6px 20px var(--card-shadow); transition:transform 0.2s; position:relative; }
body.dark-mode .card { background:#232323; box-shadow:0 6px 20px rgba(0,0,0,0.6);}
.card:hover { transform:translateY(-6px); }
.imgwrap { height:160px; overflow:hidden; display:flex; align-items:center; justify-content:center; background:#f2f2f2; }
.imgwrap img { width:100%; height:100%; object-fit:cover; }
.card-body { padding:12px 14px; }
.card-body h3 { margin:0;font-size:16px;font-weight:600;color:#333; }
body.dark-mode .card-body h3 { color:#f2f2f2; }
.desc { font-size:13px;color:#666;margin:4px 0;min-height:36px; }
body.dark-mode .desc { color:#aaa; }
.price { font-weight:700;margin:6px 0; }
.meta { font-size:12px;color:#777; }
body.dark-mode .meta { color:#bbb; }
.badge { display:inline-block;background:var(--accent);color:#fff;font-size:11px;padding:2px 6px;border-radius:6px;margin-bottom:4px; }

/* Actions */
.actions { display:flex; justify-content:space-between; align-items:center; margin-top:8px; gap:8px; }
.btn { padding:6px 10px;border-radius:8px;font-size:13px;cursor:pointer;border:none; }
.btn-cart { background:var(--accent);color:#fff; flex:1; text-align:center; text-decoration:none; display:inline-block; }
.btn-wish { background:#eee;color:#333; width:40px; }
body.dark-mode .btn-wish { background:#444;color:#f5f5f5; }
.link-overlay { position:absolute; inset:0; z-index:1; }
.actions > * { position:relative; z-index:2; }

.cart-fab { position:fixed; right:18px; bottom:18px; background:var(--accent); color:#fff; border:none; border-radius:50px; padding:12px 16px; font-weight:600; box-shadow:0 12px 30px rgba(0,0,0,.2); cursor:pointer; }
.cart-fab .badge { background:#fff; color:#222; font-weight:700; margin-left:6px; }

/* No results */
.no-results { font-size:16px;font-weight:600;color:#777;text-align:center;padding:30px;grid-column:1/-1; }
body.dark-mode .no-results { color:#aaa; }
</style>
</head>
<body>

<header>
  <nav class="navbar">
    <div class="logo animated-logo"><i class="fas fa-utensils"></i> <span>FlavorFindr</span></div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="menu.php" class="active">Menu</a></li>
      <li><a href="discover.php">Discover</a></li>
      
      <li><a href="gallery.php">Gallery</a></li>
      <li><a href="blog.php">Blog</a></li>
      
 <?php if (!isset($_SESSION['username'])): ?>
    
    <li><a href="role_select.html">Login</a></li>
  <?php else: ?>
   
    <li>
      <a href="profile.php">
        <i class="fas fa-user-circle"></i> Profile
      </a>
    </li>
  <?php endif; ?>
      
      <li><button id="theme-toggle"><i class="fas fa-moon"></i></button></li>
    </ul>
  </nav>
</header>

<!-- Hero Slider -->
<div class="hero-banner">
  <?php while($slide=$slider_res && $slide=$slider_res->fetch_assoc()): ?>
<div class="slide" style="background-image: url('images/15.jpg');"></div>

  <?php endwhile; ?>
  <div class="overlay"></div>
  <div class="content">
    <h1> Local Vendors & Tasty Dishes</h1>
    <p>Fresh, home-style and street food — delivered by local cooks and vendors.</p>
  </div>
</div>

<main class="wrap">
  <div class="toolbar">
    <form class="search-bar" id="searchForm">
      <input type="text" id="searchInput" placeholder="Search dishes, cuisines, categories...">
      <button type="submit"><i class="fas fa-search"></i></button>
    </form>
    <div class="filters">
      <select id="filterCategory"><option value="all">All Categories</option>
        <?php foreach($cats as $c): ?><option value="<?= strtolower(esc($c)) ?>"><?= esc($c) ?></option><?php endforeach; ?>
      </select>
      <select id="filterCuisine"><option value="all">All Cuisines</option>
        <?php foreach($cuisines as $cu): ?><option value="<?= strtolower(esc($cu)) ?>"><?= esc($cu) ?></option><?php endforeach; ?>
      </select>
      <select id="filterSort">
        <option value="newest">Newest</option>
        <option value="low">Price: Low → High</option>
        <option value="high">Price: High → Low</option>
      </select>
      <button type="button" id="filterVeg">Veg Only</button>
    </div>
  </div>

  <div class="grid" id="dishGrid">
    <?php if ($res && $res->num_rows): ?>
      <?php while($r=$res->fetch_assoc()): 
        $img='images/'.esc($r['image']); 
        $did=(int)$r['id']; 
        $hearted=in_array($did,$wishIds,true);
      ?>
      <article class="card dish-card"
        data-id="<?= $did ?>"
        data-name="<?= strtolower(esc($r['name'])) ?>"
        data-category="<?= strtolower(esc($r['category'])) ?>"
        data-cuisine="<?= strtolower(esc($r['cuisine'])) ?>"
        data-diet="<?= strtolower(esc($r['diet_type'])) ?>"
        data-price="<?= (float)$r['price_full'] ?>"
      >
        <a class="link-overlay" href="dish.php?id=<?= $did ?>"></a>
        <div class="imgwrap"><img src="<?= $img ?>" alt="<?= esc($r['name']) ?>"></div>
       <div class="card-body">
    <span class="badge"><?= esc($r['category']) ?></span>
    <h3><?= esc($r['name']) ?></h3>
    
    <!-- Average rating stars -->
    <div class="rating">
    <?php
        $did = (int)$r['id'];
        $avg = $ratings[$did]['avg'] ?? 0;
        $full = floor($avg);
        $half = ($avg - $full) >= 0.5 ? true : false;
        $empty = 5 - $full - ($half ? 1 : 0);

        for($i=0;$i<$full;$i++) echo '<span style="color:gold;">&#9733;</span>';
        if($half) echo '<span style="color:gold;">&#9733;</span>'; // optional: use half star icon
        for($i=0;$i<$empty;$i++) echo '<span style="color:#ccc;">&#9733;</span>';
    ?>
    <small>(<?= $ratings[$did]['count'] ?? 0 ?>)</small>
    </div>

    <p class="desc"><?= esc($r['description']) ?></p>
    <div class="price"><?= !empty($r['price_half']) ? "Half ₹".esc($r['price_half'])." • Full ₹".esc($r['price_full']) : "₹".esc($r['price_full']) ?></div>
    <div class="meta"><?= esc($r['diet_type']) ?> • <?= esc($r['cuisine']) ?> • <?= esc($r['prep_time']) ?></div>
    <div class="actions">
        <a href="dish.php?id=<?= $did ?>" class="btn btn-cart"><i class="fas fa-cart-plus"></i> Add</a>
        <button class="btn btn-wish" data-id="<?= $did ?>"><i class="<?= $hearted?'fas':'far' ?> fa-heart"></i></button>
    </div>
</div>

      </article>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-results">No dishes available right now.</div>
    <?php endif; ?>
  </div>
</main>

<button class="cart-fab" onclick="location.href='cart.php'">
  <i class="fas fa-shopping-bag"></i> Cart <span class="badge" id="cartCount">0</span>
</button>


<script>
// Hero slider
let slides=document.querySelectorAll('.hero-banner .slide'); let cur=0;
function showSlide(){ if(!slides.length) return; slides.forEach(s=>s.classList.remove('active')); slides[cur].classList.add('active'); cur=(cur+1)%slides.length; }
setInterval(showSlide,4000); showSlide();

// Theme toggle
const themeBtn=document.getElementById('theme-toggle'); const themeIcon=themeBtn.querySelector('i');
const savedTheme=localStorage.getItem('theme')||'light';
if(savedTheme==='dark'){document.body.classList.add('dark-mode'); themeIcon.classList.replace('fa-moon','fa-sun');}
themeBtn.addEventListener('click',()=>{ document.body.classList.toggle('dark-mode'); if(document.body.classList.contains('dark-mode')){ themeIcon.classList.replace('fa-moon','fa-sun'); localStorage.setItem('theme','dark');}else{ themeIcon.classList.replace('fa-sun','fa-moon'); localStorage.setItem('theme','light'); } });

// Filtering & Live Search
const searchInput=document.getElementById('searchInput');
const form=document.getElementById('searchForm');
const cards=[...document.querySelectorAll('.dish-card')];
const catSel=document.getElementById('filterCategory');
const cuiSel=document.getElementById('filterCuisine');
const sortSel=document.getElementById('filterSort');
const vegBtn=document.getElementById('filterVeg');
let vegOnly=false;

searchInput.addEventListener('input',filter);
form.addEventListener('submit',e=>e.preventDefault());
[catSel,cuiSel,sortSel].forEach(sel=>sel.addEventListener('change',filter));
vegBtn.addEventListener('click',()=>{ vegOnly=!vegOnly; vegBtn.classList.toggle('active'); filter(); });

function filter(){
  const q=(searchInput.value||'').toLowerCase().trim();
  const cat=catSel.value.toLowerCase();
  const cui=cuiSel.value.toLowerCase();
  const sort=sortSel.value;
  let visible=[];

  cards.forEach(c=>{
    const fields=[c.dataset.name,c.dataset.cuisine,c.dataset.category,c.querySelector('.desc')?.innerText.toLowerCase()||""];
    const matchesText=!q||fields.some(f=>f.includes(q));
    const matchesCat=(cat==='all'||c.dataset.category===cat);
    const matchesCui=(cui==='all'||c.dataset.cuisine===cui);
    const matchesVeg=(!vegOnly||c.dataset.diet==='veg');
    const match=matchesText&&matchesCat&&matchesCui&&matchesVeg;
    c.style.display=match?'block':'none';
    if(match) visible.push(c);
  });

  if(visible.length){
    visible.sort((a,b)=>{let pa=+a.dataset.price,pb=+b.dataset.price;if(sort==='low')return pa-pb;if(sort==='high')return pb-pa;return 0;});
    const grid=document.getElementById('dishGrid');
    visible.forEach(c=>grid.appendChild(c));
  }

  let nr=document.querySelector('.no-results'); const grid=document.getElementById('dishGrid');
  if(!visible.length){ if(!nr){ nr=document.createElement('div'); nr.className='no-results'; nr.innerText='No dishes match your search/filters.'; grid.appendChild(nr);} }
  else if(nr) nr.remove();
}

// Wishlist toggle
document.querySelectorAll('.btn-wish').forEach(btn=>btn.addEventListener('click',ev=>{
  ev.preventDefault(); ev.stopPropagation();
  fetch('api/wishlist_toggle.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'id='+encodeURIComponent(btn.dataset.id)})
  .then(r=>r.json()).then(data=>{
    if(data.status==='success'){ const ic=btn.querySelector('i'); ic.classList.toggle('fas'); ic.classList.toggle('far'); }
    else { alert(data.message); if(data.redirect) ; }
  });
}));

// Cart badge
function updateCartCount(){ fetch('api/cart_count.php').then(r=>r.json()).then(d=>{ document.getElementById('cartCount').innerText=d.count||0;}); }
updateCartCount();
</script>
</body>
</html>
<?php $conn->close(); ?>
