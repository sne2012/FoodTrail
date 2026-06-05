<?php
session_start();
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Add New Dish - TasteTrail</title>

  <!-- fonts & icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

  <!-- unified css -->
  <link rel="stylesheet" href="vendor_style.css" />
</head>
<body>
  <div class="wrapper">
    <?php include "vendor_sidebar.php"; ?>

    <div class="main-content">
      <div class="glass-dish-box">
        <h2>Add New Dish</h2>
        <form action="add_dish.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="vendor_id" value="<?= $_SESSION['vendor_id'] ?>">

          <input type="text" name="name" placeholder="Dish Name (e.g. Paneer Tikka)" required />

          <textarea name="description" placeholder="Description (e.g. Spicy grilled paneer with mint chutney)" required></textarea>

          <input type="number" name="price_half" placeholder="Half Price ₹" step="0.01" required />
          <input type="number" name="price_full" placeholder="Full Price ₹" step="0.01" required />

          <input type="text" name="quantity" placeholder="Total Quantity (e.g. 10 plates)" required />
          <input type="text" name="cuisine" placeholder="Cuisine (e.g. Indian, Chinese)" required />

          <select name="category" required>
            <option value="">-- Select Category --</option>
            <option value="Starter">Starter</option>
            <option value="Main Course">Main Course</option>
            <option value="Dessert">Dessert</option>
            <option value="Street Food">Street Food</option>
            <option value="Beverage">Beverage</option>
          </select>

          <select name="diet_type" required>
            <option value="">-- Select Diet Type --</option>
            <option value="Veg">Veg</option>
            <option value="Non-Veg">Non-Veg</option>
            <option value="Jain">Jain</option>
          </select>

          <input type="text" name="prep_time" placeholder="Preparation Time (e.g. 30 mins)" required />

          <input type="file" name="image" accept="image/*" required />

          <button type="submit">Add Dish</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
