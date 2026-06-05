<?php
session_start();
include "db.php";

if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.html");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];

// Validate dish ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Dish ID.");
}

$dish_id = intval($_GET['id']);

// Fetch dish data
$stmt = $conn->prepare("SELECT * FROM dishes WHERE id = ? AND vendor_id = ?");
$stmt->bind_param("ii", $dish_id, $vendor_id);
$stmt->execute();
$dish = $stmt->get_result()->fetch_assoc();

if (!$dish) {
    die("Dish not found or unauthorized access.");
}

// Update dish
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price_half = $_POST['price_half'];
    $price_full = $_POST['price_full'];
    $quantity = $_POST['quantity'];
    $cuisine = $_POST['cuisine'];
    $category = $_POST['category'];
    $diet_type = $_POST['diet_type'];
    $prep_time = $_POST['prep_time'];

    $image = $dish['image']; 

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . basename($_FILES['image']['name']);
        $target = "images/" . $image;
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            die("Failed to upload image.");
        }
    }

    $update_stmt = $conn->prepare("UPDATE dishes SET name=?, description=?, price_half=?, price_full=?, quantity=?, cuisine=?, category=?, diet_type=?, prep_time=?, image=? WHERE id=? AND vendor_id=?");
    $update_stmt->bind_param("ssddssssssii", $name, $description, $price_half, $price_full, $quantity, $cuisine, $category, $diet_type, $prep_time, $image, $dish_id, $vendor_id);

    if ($update_stmt->execute()) {
        header("Location: vendor_dashboard.php?msg=Dish Updated Successfully");
        exit();
    } else {
        echo "Error updating dish.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Dish - TasteTrail</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
body {
  background: url('images/8.jpg') no-repeat center center fixed;
  background-size: cover;
  margin: 0;
  font-family: 'Poppins', sans-serif;
}

.edit-container {
  max-width: 500px;
  margin: 50px auto;
  padding: 35px 25px;
  background: rgba(248, 245, 245, 0.15);
  border-radius: 25px;
  backdrop-filter: blur(15px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
  text-align: center;
  font-family: 'Poppins', sans-serif;
  animation: fadeIn 0.5s ease-in-out;
}

.edit-container h2 {
  font-size: 28px;
  font-weight: 700;
  color: #fff;
  margin-bottom: 15px;
  position: relative;
}

.edit-container h2::after {
  content: "";
  width: 50px;
  height: 3px;
  background: linear-gradient(to right, #4caf50, #66bb6a);
  display: block;
  margin: 8px auto 25px;
  border-radius: 3px;
}

.edit-container input,
.edit-container select,
.edit-container textarea {
  width: 85%;
  padding: 12px 15px;
  margin-bottom: 14px;
  border-radius: 20px;
  border: none;
  background: rgba(255, 255, 255, 0.85);
  font-size: 15px;
  color: #333;
  outline: none;
  display: block;
  margin-left: auto;
  margin-right: auto;
  box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.15);
  transition: 0.2s ease;
}

.edit-container input:focus,
.edit-container textarea:focus,
.edit-container select:focus {
  transform: scale(1.02);
  box-shadow: 0 0 8px rgba(76, 175, 80, 0.5);
}

.edit-container textarea {
  min-height: 70px;
  resize: none;
  line-height: 1.4;
}

.edit-container button {
  width: 85%;
  background: linear-gradient(to right, #4caf50, #66bb6a);
  color: white;
  border: none;
  padding: 14px;
  font-size: 1rem;
  font-weight: 600;
  border-radius: 40px;
  cursor: pointer;
  transition: 0.3s ease;
  margin-top: 10px;
}

.edit-container button:hover {
  background: linear-gradient(to right, #43a047, #388e3c);
  transform: scale(1.03);
  box-shadow: 0 5px 20px rgba(76, 175, 80, 0.4);
}

.edit-container label {
  display: block;
  font-weight: 500;
  font-size: 14px;
  color: #eee;
  text-align: left;
  margin-bottom: 6px;
  margin-left: 8%;
}

.edit-container img {
  width: 110px;
  border-radius: 12px;
  margin-bottom: 12px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3);
}

.back-btn {
  display: inline-block;
  margin-top: 20px;
  color: #fff;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}

.back-btn:hover {
  text-decoration: underline;
  color: #c8facc;
}

@keyframes fadeIn {
  from {opacity: 0; transform: translateY(10px);}
  to {opacity: 1; transform: translateY(0);}
}
  </style>
</head>
<body>
  <div class="edit-container">
    <h2>Edit Dish</h2>
    <form action="" method="POST" enctype="multipart/form-data">
      <input type="text" name="name" value="<?= htmlspecialchars($dish['name']) ?>" placeholder="Dish Name (e.g. Paneer Tikka)" required />
      <textarea name="description" placeholder="Description (e.g. Spicy grilled paneer with mint chutney)" required><?= htmlspecialchars($dish['description']) ?></textarea>
      <input type="number" name="price_half" value="<?= htmlspecialchars($dish['price_half']) ?>" placeholder="Half Price ₹" step="0.01" required />
      <input type="number" name="price_full" value="<?= htmlspecialchars($dish['price_full']) ?>" placeholder="Full Price ₹" step="0.01" required />
      <input type="text" name="quantity" value="<?= htmlspecialchars($dish['quantity']) ?>" placeholder="Total Quantity Available (e.g. 8 pcs)" required />
      <input type="text" name="cuisine" value="<?= htmlspecialchars($dish['cuisine']) ?>" placeholder="Cuisine (e.g. North Indian, Chinese)" required />

      <select name="category" required>
        <option value="">-- Select Category --</option>
        <option value="Starter" <?= $dish['category'] == 'Starter' ? 'selected' : '' ?>>Starter</option>
        <option value="Main Course" <?= $dish['category'] == 'Main Course' ? 'selected' : '' ?>>Main Course</option>
        <option value="Dessert" <?= $dish['category'] == 'Dessert' ? 'selected' : '' ?>>Dessert</option>
        <option value="Street Food" <?= $dish['category'] == 'Street Food' ? 'selected' : '' ?>>Street Food</option>
        <option value="Beverage" <?= $dish['category'] == 'Beverage' ? 'selected' : '' ?>>Beverage</option>
      </select>

      <select name="diet_type" required>
        <option value="">-- Select Diet Type --</option>
        <option value="Veg" <?= $dish['diet_type'] == 'Veg' ? 'selected' : '' ?>>Veg</option>
        <option value="Non-Veg" <?= $dish['diet_type'] == 'Non-Veg' ? 'selected' : '' ?>>Non-Veg</option>
        <option value="Jain" <?= $dish['diet_type'] == 'Jain' ? 'selected' : '' ?>>Jain</option>
      </select>

      <input type="text" name="prep_time" value="<?= htmlspecialchars($dish['prep_time']) ?>" placeholder="Preparation Time (e.g. 30 mins)" required />

      <label>Current Image:</label>
      <img src="images/<?= htmlspecialchars($dish['image']) ?>" alt="Dish Image">
      <input type="file" name="image" accept="image/*" />

      <button type="submit">Update Dish</button>
    </form>
    <a href="vendor_dashboard.php" class="back-btn">← Back to Dashboard</a>
  </div>
</body>
</html>
