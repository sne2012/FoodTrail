<?php
session_start();
include 'db.php';
$result = $conn->query("SELECT * FROM vendors");
$result = $conn->query("SELECT id, name, photo FROM vendors");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>TasteTrail - Discover Local Flavors</title>
  <link rel="stylesheet" href="style.css?v=2">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css">
</head>
<body>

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

  <!-- Hero -->
  <section class="hero-slider">
    <div class="slider" id="slider">
      <img src="images/12.jpg" alt="Cuisine 1">
      <img src="images/13.jpg" alt="Cuisine 2">
      <img src="images/3.jpg" alt="Cuisine 3">
      <img src="images/5.jpg" alt="Cuisine 4">
      <img src="images/6.jpg" alt="Cuisine 5">
      <img src="images/7.jpg" alt="Cuisine 6">
    </div>
    <div class="hero-text">
      <h1>Discover Local Flavors Near You</h1>
      <p>Find delicious street food and home-cooked meals from local vendors</p>
      <div class="search-wrapper">
        <input id="search" type="text" placeholder="Search food, vendor, or cuisine...">
        <button class="search-btn"><i class="fas fa-search"></i></button>
      </div>
    </div>
  </section>

<section class="categories">
  <h2 class="section-title">Popular Categories</h2>
  <div class="category-container">
    <div class="category-card">
      <i class="fas fa-burger"></i>
      <h3>Street Food</h3>
    </div>
    <div class="category-card">
      <i class="fas fa-leaf"></i>
      <h3>Vegan</h3>
    </div>
    <div class="category-card">
      <i class="fas fa-house-chimney"></i>
      <h3>Home Cooked</h3>
    </div>
    <div class="category-card">
      <i class="fas fa-fire"></i>
      <h3>Spicy</h3>
    </div>
    <div class="category-card">
      <i class="fas fa-candy-cane"></i>
      <h3>Sweets</h3>
    </div>
    <div class="category-card">
      <i class="fas fa-bowl-food"></i>
      <h3>Combo Meals</h3>
    </div>
    

   
    <a href="menu.php" class="category-arrow-single">
      <i class="fas fa-arrow-right"></i>
    </a>
  </div>
</section>



 
<section class="vendors">
    <h2 class="section-title">Featured Vendors</h2>
    <div class="vendor-slider" id="vendor-slider">
        <?php
        $vendorQuery = $conn->query("SELECT id, name, photo FROM vendors");
        if($vendorQuery->num_rows > 0){
            while($vendor = $vendorQuery->fetch_assoc()){
                $photo = !empty($vendor['photo']) ? $vendor['photo'] : 'images/default_vendor.jpg';
                // Wrap each vendor in a link
                echo '<a href="vendor.php?id='.$vendor['id'].'" class="vendor-card">';
                echo '<img src="'.$photo.'" alt="'.$vendor['name'].'">';
                echo '<p>'.$vendor['name'].'</p>';
                echo '</a>';
            }
        } else {
            echo '<p>No vendors found.</p>';
        }
        ?>
    </div>
</section>
<!-- FAQ Section -->
<section class="faq-section">
  <h2 class="section-title">Most Asked Questions</h2>
  <div class="faq-container">

    <div class="faq-card">
      <div class="faq-question">
        <span>How can I place an order?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        <p>Browse the menu, select dishes, add them to your cart, and checkout. You can pay online or on delivery.</p>
      </div>
    </div>

    <div class="faq-card">
      <div class="faq-question">
        <span>Can I cancel or modify my order?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        <p>You can cancel or modify your order within 5 minutes of placing it from your profile order section.</p>
      </div>
    </div>

    <div class="faq-card">
      <div class="faq-question">
        <span>Are the dishes homemade?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        <p>Yes! We connect you with local vendors, home cooks, and street food experts who prepare fresh meals.</p>
      </div>
    </div>

    <div class="faq-card">
      <div class="faq-question">
        <span>Do you offer vegan or vegetarian options?</span>
        <i class="fas fa-chevron-down"></i>
      </div>
      <div class="faq-answer">
        <p>Absolutely! Use the filters to find vegetarian, vegan, or non-vegetarian dishes easily.</p>
      </div>
    </div>

  </div>
</section>


<footer class="site-footer">
  <div class="footer-container">

    <div class="footer-about">
      <h3>TasteTrail</h3>
      <p>Connecting you to local flavors, street food, and homemade delicacies right at your doorstep.</p>
    </div>

    <div class="footer-links">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="menu.php">Menu</a></li>
        <li><a href="discover.php">Discover</a></li>
        <li><a href="blog.php">Blog</a></li>
        <li><a href="gallery.php">Gallery</a></li>
      </ul>
    </div>

    <div class="footer-contact">
      <h4>Contact Us</h4>
      <p>Email: support@flavorfindr.com</p>
      <p>Phone: +91 9876543210</p>
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-twitter"></i></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    &copy; 2025 FlavorFindr. All Rights Reserved.
  </div>
</footer>

<style>
/* FAQ Styles */
.faq-section { max-width: 1000px; margin: 50px auto; padding: 0 16px; }
.faq-container { display:flex; flex-direction:column; gap:10px; }
.faq-card { border:1px solid #ccc; border-radius:12px; overflow:hidden; transition:all 0.3s; box-shadow:0 4px 15px rgba(0,0,0,0.05);}
.faq-question { display:flex; justify-content:space-between; align-items:center; padding:15px 20px; cursor:pointer; font-weight:600; background:#f5f5f5; font-size:16px; transition:background 0.3s;}
.faq-question:hover { background:#e0e0e0; }
.faq-answer { max-height:0; overflow:hidden; transition:max-height 0.4s ease, padding 0.4s ease; padding:0 20px; background:#fff; color:#555; }
.faq-card.active .faq-answer { padding:15px 20px; max-height:300px; }
.faq-card .faq-question i { transition: transform 0.4s ease; }
.faq-card.active .faq-question i { transform: rotate(180deg); }

/* Footer Styles */
.site-footer { background:#111; color:#fff; padding:50px 16px 20px; font-family:'Poppins', sans-serif; }
.footer-container { display:flex; flex-wrap:wrap; gap:30px; max-width:1200px; margin:0 auto; }
.footer-about, .footer-links, .footer-contact { flex:1 1 250px; }
.footer-about h3, .footer-links h4, .footer-contact h4 { margin-bottom:12px; }
.footer-links ul { list-style:none; padding:0; }
.footer-links ul li { margin:6px 0; }
.footer-links ul li a { color:#fff; text-decoration:none; transition:0.3s; }
.footer-links ul li a:hover { color:#4caf50; }
.footer-contact .social-icons a { color:#fff; margin-right:12px; font-size:18px; transition:0.3s; }
.footer-contact .social-icons a:hover { color:#4caf50; }
.footer-bottom { text-align:center; margin-top:25px; font-size:14px; border-top:1px solid #333; padding-top:12px; }

/* Dark Mode Support */
body.dark-mode .faq-question { background:#222; color:#ddd; }
body.dark-mode .faq-answer { background:#333; color:#ccc; }
body.dark-mode .site-footer { background:#111; color:#ddd; }
body.dark-mode .footer-links ul li a { color:#ddd; }
body.dark-mode .footer-contact .social-icons a { color:#ddd; }
</style>

<script>
// FAQ Toggle Logic
document.querySelectorAll('.faq-card .faq-question').forEach(q=>{
  q.addEventListener('click', ()=>{
    q.parentElement.classList.toggle('active');
  });
});
</script>




  <a href="menu.php" class="floating-cta">🍽 Order Now</a>


  <script src="script.js"></script>
  <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
  <script>AOS.init({ once: true, duration: 800 });</script>

  <?php if (!isset($_SESSION['username'])): ?>
    <script>
      setTimeout(() => {
        window.location.href = "role_select.html";
      }, 5000);
    </script>
  <?php endif; ?>
<?php if (isset($_SESSION['username'])): ?>
  <div class="logout-wrapper-fixed">
    <form action="logout.php" method="POST">
      <button type="submit" class="logout-green-big">
        <i class="fas fa-sign-out-alt"></i> Logout
      </button>
    </form>
  </div>
<?php endif; ?>


<script>

document.addEventListener("keydown", function(event) {
    if (event.ctrlKey && event.shiftKey && event.key.toLowerCase() === "a") {
     
        window.location.href = "admin_login.html"; 
    }
});
const searchInput = document.getElementById('search');
const searchBtn = document.querySelector('.search-btn');

let searchResults = [];


const dropdown = document.createElement('div');
dropdown.className = 'search-dropdown';
searchInput.parentNode.appendChild(dropdown);


searchInput.addEventListener('input', function() {
    const q = this.value.trim();
    if(q.length < 1) { 
        dropdown.style.display = 'none'; 
        return; 
    }
    
    fetch('search.php?q=' + encodeURIComponent(q))
        .then(res => res.json())
        .then(data => {
            searchResults = data;
            dropdown.innerHTML = '';
            if(data.length === 0){
                dropdown.style.display = 'none';
                return;
            }

            data.forEach(item => {
                const div = document.createElement('div');
                div.innerHTML = `<img src="${item.image}" alt=""><span>${item.name}</span>`;
                div.addEventListener('click', () => {
                    window.location.href = 'dish.php?id=' + item.id; // ✅ Correct page
                });
                dropdown.appendChild(div);
            });
            dropdown.style.display = 'block';
        });
});


searchInput.addEventListener('keydown', function(e){
    if(e.key === 'Enter' && searchResults.length > 0){
        window.location.href = 'dish.php?id=' + searchResults[0].id; 
    }
});


document.addEventListener('click', function(e){
    if(!searchInput.contains(e.target) && !dropdown.contains(e.target)){
        dropdown.style.display = 'none';
    }
});


searchBtn.addEventListener('click', () => {
    if(searchResults.length > 0){
        window.location.href = 'dish.php?id=' + searchResults[0].id; 
    }
});


</script>





</body>
</html>
