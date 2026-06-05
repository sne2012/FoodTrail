<?php
session_start();
include "db.php";

/* ------------------ fetch published blogs ------------------ */
$sql = "SELECT b.*, c.name as category_name, a.username as author_name
        FROM blogs b
        LEFT JOIN blog_categories c ON b.category_id = c.id
        LEFT JOIN admins a ON b.author_id = a.id
        WHERE b.status='published'
        ORDER BY b.created_at DESC";
$blogs = $conn->query($sql);

/* ------------------ fetch categories for filter ------------------ */
$categories = [];
if ($blogs && $blogs->num_rows) {
    $blogs->data_seek(0);
    while ($b = $blogs->fetch_assoc()) {
        $cat = trim($b['category_name']) ?: 'Others';
        if (!in_array($cat, $categories, true)) $categories[] = $cat;
    }
    $blogs->data_seek(0);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Blogs - FlavorFindr</title>
<link rel="stylesheet" href="style.css?v=5">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--accent:#4caf50;--card-bg:#fff;--card-shadow: rgba(0,0,0,0.08);}
body{font-family:'Poppins',sans-serif;margin:0;background:#f8f9fa;color:#222;transition:0.3s;}
body.dark-mode{background:#111;color:#f5f5f5;}
body.dark-mode .card{background:#232323;box-shadow:0 6px 20px rgba(0,0,0,0.6);}
body.dark-mode .toolbar select,body.dark-mode .toolbar input{background:#222;color:#ddd;border-color:#333;}
/* Dark mode adjustments for cards */
body.dark-mode .card-body h3 {
    color: #fff;
}

body.dark-mode .card-body .meta {
    color: #bbb;
}

body.dark-mode .card-body .excerpt {
    color: #ccc;
}

body.dark-mode .hero-banner{color:#fff;}

main.wrap {
    padding-top: 20px;
}
/* Hero banner - same image in both modes */
.hero-banner {
    position: relative;
    height: 250px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    background: url('images/1.jpg') center/cover no-repeat;
    border-bottom-left-radius: 16px;
    border-bottom-right-radius: 16px;
    margin-bottom: 30px;
}

.hero-banner::after {
    content: '';
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.4); /* overlay for light mode */
    border-bottom-left-radius: 16px;
    border-bottom-right-radius: 16px;
}

body.dark-mode .hero-banner::after {
    background: rgba(0,0,0,0.6); /* dark overlay in dark mode */
}

.hero-content {
    position: relative;
    z-index: 1;
}



.toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 30px;
    align-items: center;
    justify-content: flex-start;
}

.toolbar input,
.toolbar select {
    padding: 12px 16px;
    border-radius: 12px;
    border: 1px solid #ccc;
    font-size: 15px;
    width: 220px;
    transition: all 0.3s ease;
    outline: none;
    background: #fff;
    box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.toolbar input:focus,
.toolbar select:focus {
    border-color: var(--accent);
    box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
}

/* Hover effect for select and input */
.toolbar input:hover,
.toolbar select:hover {
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

/* Button Styling */
.toolbar button {
    padding: 12px 20px;
    border: none;
    border-radius: 12px;
    background: var(--accent);
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
}

.toolbar button:hover {
    background: #45a049;
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(0,0,0,0.2);
}


.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;}
@media(min-width:992px){.grid{grid-template-columns:repeat(3,1fr);}}

.card{background:var(--card-bg);border-radius:12px;overflow:hidden;box-shadow:0 6px 20px var(--card-shadow);transition:transform 0.2s;}
.card:hover{transform:translateY(-6px);}
.card img{width:100%;height:180px;object-fit:cover;}
.card-body{padding:14px;}
.card-body h3{margin:0;font-size:18px;color:#333;}
.card-body .meta{font-size:12px;color:#555;margin-bottom:8px;}
.card-body .excerpt{font-size:14px;color:#666;min-height:40px;margin-bottom:8px;}
.card-body a.btn{display:inline-block;background:var(--accent);color:#fff;padding:6px 12px;border-radius:6px;font-size:14px;text-decoration:none;transition:0.3s;}
.card-body a.btn:hover{opacity:0.85;}
</style>
</head>
<body>

<header>
  <nav class="navbar">
    <div class="logo animated-logo"><i class="fas fa-utensils"></i> <span>FlavorFindr</span></div>
    <ul class="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="menu.php">Menu</a></li>
      <li><a href="discover.php">Discover</a></li>
      <li><a href="gallery.php">Gallery</a></li>
      <li><a href="blog.php" class="active">Blog</a></li>
      <?php if (!isset($_SESSION['username'])): ?>
        <li><a href="role_select.html">Login</a></li>
      <?php else: ?>
        <li><a href="profile.php"><i class="fas fa-user-circle"></i> Profile</a></li>
      <?php endif; ?>
      <li><button id="theme-toggle"><i class="fas fa-moon"></i></button></li>
    </ul>
  </nav>
</header>

<!-- Hero -->
<div class="hero-banner">
  <div class="hero-content">
    <h1>Our Blogs</h1>
    <p>Read the latest recipes, stories, and tips from local vendors</p>
  </div>
</div>


<main class="wrap">
  <div class="toolbar">
    <input type="text" id="searchInput" placeholder="Search blogs...">
    <select id="filterCategory">
      <option value="all">All Categories</option>
      <?php foreach($categories as $c): ?>
        <option value="<?= strtolower(htmlspecialchars($c)) ?>"><?= htmlspecialchars($c) ?></option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="grid" id="blogGrid">
    <?php if($blogs->num_rows>0): ?>
      <?php while($b = $blogs->fetch_assoc()): ?>
        <div class="card blog-card" 
             data-title="<?= strtolower(htmlspecialchars($b['title'])) ?>" 
             data-category="<?= strtolower(htmlspecialchars($b['category_name'])) ?>">
          <?php if($b['featured_image'] && file_exists('images/'.$b['featured_image'])): ?>
            <img src="images/<?= $b['featured_image'] ?>" alt="<?= htmlspecialchars($b['title']) ?>">
          <?php endif; ?>
          <div class="card-body">
            <h3><?= htmlspecialchars($b['title']) ?></h3>
            <div class="meta">Category: <?= htmlspecialchars($b['category_name']) ?> | Author: <?= htmlspecialchars($b['author_name']) ?> | <?= date("d M Y", strtotime($b['created_at'])) ?></div>
            <div class="excerpt"><?= substr(strip_tags($b['content']),0,120) ?>...</div>
            <a href="api/blog_detail.php?id=<?= $b['id'] ?>" class="btn">Read More</a>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No blogs found.</p>
    <?php endif; ?>
  </div>
</main>

<script>
// Theme toggle
const themeBtn = document.getElementById('theme-toggle');
const themeIcon = themeBtn.querySelector('i');
const savedTheme = localStorage.getItem('theme')||'light';
if(savedTheme==='dark'){document.body.classList.add('dark-mode'); themeIcon.classList.replace('fa-moon','fa-sun');}
themeBtn.addEventListener('click',()=>{
  document.body.classList.toggle('dark-mode');
  if(document.body.classList.contains('dark-mode')){
    themeIcon.classList.replace('fa-moon','fa-sun');
    localStorage.setItem('theme','dark');
  } else {
    themeIcon.classList.replace('fa-sun','fa-moon');
    localStorage.setItem('theme','light');
  }
});

// Blog search & filter
const searchInput = document.getElementById('searchInput');
const categorySelect = document.getElementById('filterCategory');
const cards = [...document.querySelectorAll('.blog-card')];

function filterBlogs(){
  const q = (searchInput.value||'').toLowerCase();
  const cat = categorySelect.value.toLowerCase();
  cards.forEach(c=>{
    const title = c.dataset.title;
    const category = c.dataset.category;
    const match = (q==='' || title.includes(q)) && (cat==='all' || category===cat);
    c.style.display = match ? 'block' : 'none';
  });
}

searchInput.addEventListener('input',filterBlogs);
categorySelect.addEventListener('change',filterBlogs);
</script>

</body>
</html>
<?php $conn->close(); ?>
