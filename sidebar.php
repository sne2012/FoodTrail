<!-- sidebar.php -->
<div class="sidebar">
  <h4 class="text-center mb-4">Admin Panel</h4>
  <ul class="nav flex-column">
    <li class="nav-item">
      <a href="admin_dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=="admin_dashboard.php" ? 'active' : ''; ?>">
        Dashboard
      </a>
    </li>
    <li class="nav-item">
      <a href="manage_vendors.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=="manage_vendors.php" ? 'active' : ''; ?>">
        Manage Vendors
      </a>
    </li>
    <li class="nav-item">
      <a href="manage_customers.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=="manage_customers.php" ? 'active' : ''; ?>">
        Manage Customers
      </a>
    </li>
    <li class="nav-item">
      <a href="manage_orders.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=="manage_orders.php" ? 'active' : ''; ?>">
        Orders
      </a>
    </li>
    
    <li class="nav-item">
      <a href="admin_reviews.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=="admin_reviews.php" ? 'active' : ''; ?>">
        All Reviews
      </a>
    </li>
    <li class="nav-item">
      <a href="admin_upload_gallery.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=="admin_upload_gallery.php" ? 'active' : ''; ?>">
        Upload Gallery
      </a>
    <li class="nav-item">
  <a href="admin/admin_blogs.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF'])=="admin_blogs.php" ? 'active' : ''; ?>">
    Upload Blogs
  </a>
</li>

    <li class="nav-item">
      <a href="logout.php" class="nav-link text-danger">Logout</a>
    </li>
  </ul>
</div>

