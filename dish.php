<?php
session_start();
include "db.php";
include "auth.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header("Location: menu.php"); exit; }

$stmt = $conn->prepare("SELECT * FROM dishes WHERE id=? AND availability='1'");
$stmt->bind_param("i", $id);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$d) { header("Location: menu.php"); exit; }

/* check wished */
$hearted = false;
if (cid()) {
    $cid = cid();
    $q = $conn->prepare("SELECT 1 FROM wishlist WHERE customer_id=? AND dish_id=?");
    $q->bind_param("ii", $cid, $id);
    $q->execute();
    $q->store_result();
    $hearted = $q->num_rows > 0;
    $q->close();
}

/* fetch average rating */
$avg_rating = 0;
$stmt = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews FROM reviews WHERE dish_id=?");
$stmt->bind_param("i", $d['id']);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($res['total_reviews'] > 0) {
    $avg_rating = round($res['avg_rating'], 1);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title><?= htmlspecialchars($d['name']) ?> - FlavorFindr</title>
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --bg:#f0f2f5;
  --text:#222;
  --card:rgba(255,255,255,0.75);
  --accent:#27ae60;
  --blur:20px;
}
body.dark {
  --bg:#0f0f0f;
  --text:#f1f1f1;
  --card:rgba(30,30,30,0.75);
  --accent:#27ae60;
  --blur:20px;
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
  font-size:20px;
  cursor:pointer;
  color:var(--text);
}
.page{
  max-width:1200px;
  margin:30px auto;
  padding:20px;
}
.detail{
  display:grid;
  grid-template-columns:1fr;
  gap:25px;
}
@media(min-width:900px){
  .detail{grid-template-columns:1.1fr 1fr;}
}
.heroimg img{
  width:100%;
  border-radius:20px;
  box-shadow:0 8px 22px rgba(0,0,0,.25);
}
.block{
  background:var(--card);
  backdrop-filter: blur(var(--blur));
  -webkit-backdrop-filter: blur(var(--blur));
  border-radius:20px;
  padding:24px;
  box-shadow:0 6px 18px rgba(0,0,0,.2);
}
.block h2{margin:0 0 10px;font-size:28px;}
.block p{line-height:1.6;}
.price{
  font-size:22px;
  font-weight:700;
  margin:15px 0;
  color:var(--accent);
}
label{font-weight:600;margin-right:6px;}
select,input[type=number]{
  padding:8px 12px;
  border-radius:8px;
  border:1px solid #ccc;
  font-size:15px;
  margin-top:8px;
}
.actions{
  display:flex;
  gap:12px;
  margin-top:18px;
}
.btn{
  padding:12px 18px;
  border:none;
  border-radius:12px;
  cursor:pointer;
  font-weight:600;
  transition:.3s;
}
.review-star { font-size:18px; color:gold; margin-right:2px; }
.rating span { font-size:16px; margin-right:1px; }
.rating small { margin-left:4px; color:#555; }
.btn-primary{background:var(--accent);color:#fff;}
.btn-primary:hover{background:#219150;}
.btn-gray{background:#ddd;color:#333;}
.btn-gray:hover{background:#ccc;}
.review-star{font-size:20px;color:gold;}
/* Review Section */
.review-box{
  margin-top:25px;
  background:var(--card);
  padding:20px;
  border-radius:16px;
}
.review{
  background:var(--bg);
  padding:15px;
  margin-bottom:15px;
  border-radius:12px;
}
.review strong{display:block;margin-bottom:6px;}
.review small{color:#666;}
.reply{background:rgba(0,0,0,.05);padding:8px;margin-top:8px;border-radius:8px;}
/* Review form */
.star-rating { font-size: 28px; cursor: pointer; color: #ccc; margin-bottom:8px; }
.star-rating .selected{color: gold;}
textarea{
  width:100%;
  margin-top:10px;
  border-radius:8px;
  border:1px solid #ccc;
  padding:10px;
  font-size:15px;
  resize:vertical;
}
form button{
  margin-top:10px;
  padding:10px 16px;
  border:none;
  border-radius:8px;
  background:var(--accent);
  color:#fff;
  font-weight:600;
  cursor:pointer;
}
form button:hover{background:#219150;}
</style>
</head>
<body>
  <header>
    <a href="menu.php" class="btn btn-gray"><i class="fa fa-arrow-left"></i> Back</a>
    <button id="themeToggle" class="theme-btn"><i class="fa fa-moon"></i></button>
  </header>

  <div class="page">
    <div class="detail">
      <div class="heroimg">
        <img src="images/<?= htmlspecialchars($d['image']) ?>" alt="<?= htmlspecialchars($d['name']) ?>">
      </div>
      <div class="block">

        <!-- Average Rating Display -->
        <div style="margin-bottom:12px;">
        <?php
        if($res['total_reviews'] > 0){
            $full_stars = floor($avg_rating);
            $half_star = ($avg_rating - $full_stars) >= 0.5 ? true : false;
            for($i=1;$i<=$full_stars;$i++){ echo '<span class="review-star">&#9733;</span>'; }
            if($half_star){ echo '<span class="review-star">&#9733;</span>'; }
            $empty_stars = 5 - $full_stars - ($half_star?1:0);
            for($i=1;$i<=$empty_stars;$i++){ echo '<span class="review-star" style="color:#ccc;">&#9733;</span>'; }
            echo " <small>({$res['total_reviews']} reviews, Avg: $avg_rating)</small>";
        } else {
            echo "<small>No reviews yet</small>";
        }
        ?>
        </div>

        <h2><?= htmlspecialchars($d['name']) ?></h2>
        <div><?= htmlspecialchars($d['diet_type']) ?> • <?= htmlspecialchars($d['cuisine']) ?> • <?= htmlspecialchars($d['prep_time']) ?></div>
        <p><?= htmlspecialchars($d['description']) ?></p>

        <div class="price">
          <?php if (!empty($d['price_half'])): ?>
            Half ₹<?= htmlspecialchars($d['price_half']) ?> • Full ₹<?= htmlspecialchars($d['price_full']) ?>
          <?php else: ?>
            ₹<?= htmlspecialchars($d['price_full']) ?>
          <?php endif; ?>
        </div>

        <div style="margin-top:12px;">
          <label>Size:</label>
          <select id="variant">
            <?php if (!empty($d['price_half'])): ?><option value="half">Half</option><?php endif; ?>
            <option value="full">Full</option>
          </select>

          <label style="margin-left:10px;">Qty:</label>
          <input type="number" id="qty" min="1" value="1" style="width:90px">
        </div>

        <div class="actions">
          <button class="btn btn-primary" id="addCart"><i class="fa fa-cart-plus"></i> Add to Cart</button>
          <button class="btn btn-gray" id="wish"><i class="<?= $hearted?'fas':'far' ?> fa-heart"></i></button>
        </div>
      </div>
    </div>

    <!-- Review Section -->
    <div class="review-box">
      <h3>Write a Review</h3>
      <form method="POST" action="submit_review.php" id="reviewForm">
        <input type="hidden" name="dish_id" value="<?= $d['id'] ?>">
        <input type="hidden" name="rating" id="rating" value="0">
        <div class="star-rating">
            <span class="star" data-value="1">&#9733;</span>
            <span class="star" data-value="2">&#9733;</span>
            <span class="star" data-value="3">&#9733;</span>
            <span class="star" data-value="4">&#9733;</span>
            <span class="star" data-value="5">&#9733;</span>
        </div>
        <textarea name="comment" placeholder="Write your review..." required></textarea>
        <button type="submit">Submit Review</button>
      </form>

      <h3 style="margin-top:25px;">Customer Reviews</h3>
      <?php
      $stmt = $conn->prepare("
        SELECT r.*, c.username 
        FROM reviews r
        JOIN customers c ON r.customer_id = c.id
        WHERE r.dish_id=?
        ORDER BY r.created_at DESC
      ");
      $stmt->bind_param("i", $d['id']);
      $stmt->execute();
      $res = $stmt->get_result();

      if($res->num_rows > 0){
          while($row = $res->fetch_assoc()):
      ?>
      <div class="review">
          <strong><?php echo htmlspecialchars($row['username']); ?></strong>
          <div>
              <?php for($i=1;$i<=5;$i++): ?>
                  <span style="color:<?php echo ($i <= $row['rating']) ? 'gold' : '#ccc'; ?>;font-size:18px;">&#9733;</span>
              <?php endfor; ?>
          </div>
          <p><?php echo htmlspecialchars($row['comment']); ?></p>
          <?php if(!empty($row['vendor_reply'])): ?>
              <div class="reply"><b>Vendor Reply:</b> <?php echo htmlspecialchars($row['vendor_reply']); ?></div>
          <?php endif; ?>
          <small><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></small>
      </div>
      <?php 
          endwhile; 
      } else {
          echo "<p>No reviews yet.</p>";
      }
      ?>
    </div>
  </div>

<script>
const toggle=document.getElementById('themeToggle');
const body=document.body;
if(localStorage.getItem("theme")==="dark"){body.classList.add("dark");toggle.innerHTML='<i class="fa fa-sun"></i>';}
toggle.addEventListener("click",()=>{body.classList.toggle("dark");
 if(body.classList.contains("dark")){localStorage.setItem("theme","dark");toggle.innerHTML='<i class="fa fa-sun"></i>';}
 else{localStorage.setItem("theme","light");toggle.innerHTML='<i class="fa fa-moon"></i>';}});

document.getElementById('addCart').onclick=function(){
  const variant=document.getElementById('variant').value;
  const qty=document.getElementById('qty').value;
  fetch('api/cart_add.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:'id=<?= (int)$d["id"] ?>&variant='+encodeURIComponent(variant)+'&qty='+encodeURIComponent(qty)}).then(r=>r.json()).then(data=>{
      if(data.status==='success'){alert('Added to cart!');location.href='cart.php';}
      else{alert(data.message);if(data.redirect)location.href=data.redirect;}
  });
};
document.getElementById('wish').onclick=function(){
  fetch('api/wishlist_toggle.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:'id=<?= (int)$d["id"] ?>'}).then(r=>r.json()).then(d=>{
      if(d.status==='success'){location.reload();}
      else{alert(d.message);if(d.redirect)location.href=d.redirect;}
  });
};
document.getElementById('reviewForm').addEventListener('submit', function(e){
  let rating = document.getElementById('rating').value;
  if(rating < 1 || rating > 5){
      alert('Please select a rating before submitting!');
      e.preventDefault();
  }
});
document.querySelectorAll('.star').forEach(star => {
  star.addEventListener('click', function(){
      let value = this.getAttribute('data-value');
      document.getElementById('rating').value = value;
      document.querySelectorAll('.star').forEach(s => s.classList.remove('selected'));
      for (let i = 0; i < value; i++) {
          document.querySelectorAll('.star')[i].classList.add('selected');
      }
  });
});
</script>
</body>
</html>
