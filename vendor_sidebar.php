<div class="sidebar">
  <h2>Vendor Panel</h2>
  <ul>
    <li><a href="vendor_dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'vendor_dashboard.php' ? 'active' : '' ?>"><i class="fas fa-chart-line"></i> Dashboard</a></li>
    <li><a href="add_dish_form.php" class="<?= basename($_SERVER['PHP_SELF']) == 'add_dish_form.php' ? 'active' : '' ?>"><i class="fas fa-utensils"></i> Add Dish</a></li>
    <li><a href="edit_delete_dishes.php" class="<?= basename($_SERVER['PHP_SELF']) == 'edit_delete_dishes.php' ? 'active' : '' ?>"><i class="fas fa-edit"></i> Manage Dishes</a></li>
    <li><a href="vendor_orders.php" class="<?= basename($_SERVER['PHP_SELF']) == 'vendor_orders.php' ? 'active' : '' ?>"><i class="fas fa-receipt"></i> Orders</a></li>
    <li><a href="vendor_blogs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'vendor_blogs.php' ? 'active' : '' ?>"><i class="fas fa-blog"></i> Blog</a></li> <!-- Added Blog link -->
    <li><a href="vendor_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
  </ul>
</div>
