<?php
session_start();
include "db.php";
?>
<?php
include "db.php";

// Fetch all vendors
$vendors = $conn->query("SELECT * FROM vendors");

// Fetch all dishes grouped by vendor
$dish_map = [];
$dish_res = $conn->query("SELECT * FROM dishes ORDER BY created_at DESC");
while ($d = $dish_res->fetch_assoc()) {
    $dish_map[$d['vendor_id']][] = $d;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Discover - TasteTrail</title>
  <link rel="stylesheet" href="style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
  <style>
    body {
  background-color: #f7f3f3; /* dark base */
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 20 20'%3E%3Cg fill='%2336d399' fill-opacity='0.2'%3E%3Ccircle cx='3' cy='3' r='3'/%3E%3C/g%3E%3C/svg%3E");
  background-repeat: repeat;
}

    .parallax-banner {
      height: 50vh;
      background-image: url('images/13.jpg');
      background-attachment: fixed;
      background-size: cover;
      background-position: center;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-shadow: 0 3px 10px rgba(0,0,0,0.5);
      font-size: 2.5rem;
      font-weight: 600;
    }
    
    .vendor-card {
      background: rgba(255,255,255,0.1);
      border-radius: 15px;
      backdrop-filter: blur(10px);
      padding: 20px;
      margin-bottom: 40px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.3);
    }
    .vendor-header {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .vendor-header img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #4caf50;
    }
    .vendor-header h3 {
      color: #fff;
      margin: 0;
    }
    .dish-list {
      display: flex;
      flex-wrap: wrap;
      margin-top: 20px;
      gap: 20px;
    }
    .dish-box {
      background: rgba(255,255,255,0.06);
      padding: 15px;
      border-radius: 15px;
      width: 200px;
      color: white;
      backdrop-filter: blur(5px);
      box-shadow: 0 3px 15px rgba(0,0,0,0.2);
    }
    .dish-box img {
      width: 100%;
      height: 120px;
      object-fit: cover;
      border-radius: 12px;
    }
    .dish-box h4 {
      margin: 10px 0 5px;
      color: #aaffaa;
      font-size: 16px;
    }
    .dish-box p {
      font-size: 14px;
      margin: 0;
    }
    .dish-badge {
      display: inline-block;
      background: #4caf50;
      padding: 2px 10px;
      border-radius: 12px;
      justify-content: center;
      font-size: 12px;
      margin-top: 5px;
    }
    .order-btn {
    display: inline-block;
    padding: 10px 18px;
    margin-top: 12px;
    background: linear-gradient(135deg, #43a047, #66bb6a);
    color: #fff;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  }
  .order-btn:hover {
    background: linear-gradient(135deg, #2e7d32, #43a047);
    transform: scale(1.05);
  }
  </style>
</head>
<body>

<!-- Navbar -->
<header>
   <nav class="navbar">
      <div class="logo animated-logo">
        <i class="fas fa-utensils"></i>
        <span class="brand-name">FlavorFindr</span>
      </div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="menu.php">Menu</a></li>

        <li><a href="discover.php">Discover</a></li>
       
        <li><a href="gallery.php">Gallery</a></li>
        <li><a href="blog.html">Blog</a></li>
       <?php if (!isset($_SESSION['username'])): ?>
   <li><a href="role_select.html">Login</a></li>
<?php else: ?>
   <li>
      <a href="profile.php">
         <i class="fas fa-user-circle"></i> Profile
      </a>
   </li>
<?php endif; ?>


       <li><button id="theme-toggle" class="theme-toggle"><i class="fas fa-moon"></i></button></li>
      </ul>
    </nav>
</header>

<!-- Parallax Banner -->
<div class="parallax-banner">
  Discover Tasty Vendors
</div>

<!-- Vendor + Dishes Section -->
<div style="padding: 40px; max-width: 1200px; margin: auto;">
  <?php while ($vendor = $vendors->fetch_assoc()): ?>
    <div class="vendor-card" data-aos="fade-up">
      <div class="vendor-header">
        <img src="<?= htmlspecialchars($vendor['photo']) ?>" alt="Vendor Photo">
        <div>
          <h3><?= htmlspecialchars($vendor['name']) ?></h3>
          <p style="color: #ccc;"><?= htmlspecialchars($vendor['email']) ?> | <?= htmlspecialchars($vendor['phone']) ?></p>
        </div>
      </div>

      <?php if (!empty($dish_map[$vendor['id']])): ?>
        <div class="dish-list">
          <?php
          $dishes = array_slice($dish_map[$vendor['id']], 0, 3); // show max 3
          foreach ($dishes as $dish): ?>
    <div class="dish-box">
  <img src="images/<?= htmlspecialchars($dish['image']) ?>" alt="Dish Image">
  <h4><?= htmlspecialchars($dish['name']) ?></h4>
  <p>₹<?= $dish['price_full'] ?> | <?= $dish['diet_type'] ?></p>
  <span class="dish-badge"><?= $dish['category'] ?></span>

  <!-- Order Button -->
  <div>
    <a href="dish.php?id=<?= (int)$dish['id'] ?>" class="order-btn">
      <i class="fas fa-shopping-cart"></i> Order Now
    </a>
  </div>
</div>


          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p style="color: #aaa; margin-top: 15px;">No dishes added yet.</p>
      <?php endif; ?>
    </div>
  <?php endwhile; ?>
</div>

<script src="script.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script>AOS.init({ once: true, duration: 800 });</script>
</body>
</html>
