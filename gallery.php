<?php
session_start();
include "db.php";
?><?php
include "db.php";

// Fetch distinct categories for filter buttons
$categories = $conn->query("SELECT DISTINCT category FROM gallery WHERE status='approved'");

// Fetch all approved images
$images = $conn->query("SELECT * FROM gallery WHERE status='approved' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Gallery - TasteTrail</title>
<link rel="stylesheet" href="style.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
<!-- Lightbox CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" />

<style>
  body { font-family: 'Poppins', sans-serif; }
  .gallery-section { padding: 40px; max-width: 1200px; margin: auto; }
  .section-title { text-align:center; font-size:2.5rem; margin-bottom: 30px; }

  /* Filter Buttons */
  .filter-btns { text-align:center; margin-bottom: 30px; }
  .filter-btns button {
    background: #4caf50;
    color: #fff;
    border:none;
    padding: 10px 20px;
    border-radius: 25px;
    margin:5px;
    cursor:pointer;
    transition:0.3s;
    font-weight:600;
  }
  .filter-btns button:hover, .filter-btns button.active { background: #45a049; }

  /* Grid */
  .gallery-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px,1fr)); gap:20px; }
  .gallery-item { position:relative; overflow:hidden; border-radius:15px; cursor:pointer; }
  .gallery-item img { width:100%; height:200px; object-fit:cover; transition:0.4s ease; }
  .gallery-item:hover img { transform:scale(1.1); }

  /* Overlay */
  .gallery-overlay {
    position:absolute;
    bottom:0; left:0; right:0;
    background:rgba(0,0,0,0.6);
    color:#fff;
    padding:10px;
    text-align:center;
    transform: translateY(100%);
    transition:0.3s;
  }
  .gallery-item:hover .gallery-overlay { transform: translateY(0); }
  .gallery-overlay h4 { margin:0; font-size:1.1rem; }
  .gallery-overlay p { margin:2px 0 0; font-size:0.9rem; color:#aaffaa; }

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
    <li><button id="theme-toggle" class="theme-toggle"><i class="fas fa-moon"></i></button></li>
  </ul>
 </nav>
</header>

<div class="gallery-section">
  <h2 class="section-title" data-aos="fade-up">Delicious Moments</h2>

  <!-- Filter Buttons -->
  <div class="filter-btns">
    <button class="filter-btn active" data-filter="all">All</button>
    <?php while($cat = $categories->fetch_assoc()): ?>
      <button class="filter-btn" data-filter="<?= htmlspecialchars($cat['category']) ?>"><?= htmlspecialchars($cat['category']) ?></button>
    <?php endwhile; ?>
  </div>

  <!-- Gallery Grid -->
  <div class="gallery-grid">
    <?php while($img = $images->fetch_assoc()): ?>
      <div class="gallery-item" data-category="<?= htmlspecialchars($img['category']) ?>" data-aos="zoom-in">
        <a href="images/gallery/<?= htmlspecialchars($img['image']) ?>" data-lightbox="gallery" data-title="<?= htmlspecialchars($img['title']) ?>">
          <img src="images/gallery/<?= htmlspecialchars($img['image']) ?>" alt="<?= htmlspecialchars($img['title']) ?>">
        </a>
        <div class="gallery-overlay">
          <h4><?= htmlspecialchars($img['title']) ?></h4>
          <p><?= htmlspecialchars($img['category']) ?></p>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

<script src="script.js"></script>
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>

<script>
  AOS.init({ once: true, duration: 800 });

  // Filter functionality
  const filterBtns = document.querySelectorAll('.filter-btn');
  const galleryItems = document.querySelectorAll('.gallery-item');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const filter = btn.dataset.filter;
      galleryItems.forEach(item => {
        if(filter === 'all' || item.dataset.category === filter){
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });
  });
  
</script>
</body>
</html>
