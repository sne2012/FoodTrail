   <nav class="navbar">
      <div class="logo animated-logo">
        <i class="fas fa-utensils"></i>
        <span class="brand-name">FlavorFindr</span>
      </div>
      <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="menu.php" class="active">Menu</a></li>
        <li><a href="discover.php">Discover</a></li>
        <li><a href="order.php">Orders</a></li>
        <li><a href="gallery.html">Gallery</a></li>
        <li><a href="blog.html">Blog</a></li>
        <li><a href="contact.html">Contact</a></li>
        <?php if (!isset($_SESSION['username'])): ?>
          <li><a href="role_select.html">Login</a></li>
        <?php else: ?>
          <li><a href="profile.php"><?= htmlspecialchars($_SESSION['username']) ?></a></li>
        <?php endif; ?>
        <li><button id="theme-toggle" class="theme-toggle"><i class="fas fa-moon"></i></button></li>
      </ul>
    </nav>a