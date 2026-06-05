<?php
session_start();
include "db.php";

if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.html");
    exit();
}

$vendor_id = $_SESSION['vendor_id'];

$stmt = $conn->prepare("SELECT * FROM dishes WHERE vendor_id = ?");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$dishes = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Dishes - TasteTrail</title>
    <link rel="stylesheet" href="vendor_style.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
     body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.9)), url('images/8.jpg') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
    }
    .wrapper {
      display: flex;
    }
    .main-content {
      margin-left: 260px;
      padding: 40px 30px;
      width: calc(100% - 260px);
    }
    h1 {
      font-size: 26px;
      margin-bottom: 30px;
      color: #caffc2;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: rgba(255,255,255,0.07);
      backdrop-filter: blur(10px);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 15px;
      text-align: left;
      color: #eee;
    }
    th {
      background: rgba(0,0,0,0.4);
    }
    tr:nth-child(even) {
      background: rgba(255,255,255,0.05);
    }
    a.action-btn {
  padding: 6px 14px;
  margin-right: 10px;
  border-radius: 6px;
  font-size: 14px;
  text-decoration: none;
  color: white;
  font-weight: 600;
  display: inline-block;
  transition: all 0.3s ease-in-out;
.edit, .delete {
  position: relative;
  padding: 12px 24px;
  font-size: 15px;
  font-weight: 600;
  border: none;
  border-radius: 8px;
  color: white;
  cursor: pointer;
  overflow: hidden;
  transition: background 0.3s ease, transform 0.3s ease;
}

/* Default colors */
.edit {
  background: #4caf50;
}

.delete {
  background: #f44336;
}

/* Hover transformation */
.edit:hover,
.delete:hover {
  transform: translateY(-2px);
}

/* Liquid Swipe Animation */
.edit::before,
.delete::before {
  content: "";
  position: absolute;
  top: 0;
  left: -100%;
  width: 120%;
  height: 100%;
  background: rgba(255, 255, 255, 0.15);
  transform: skewX(-20deg);
  transition: left 0.5s ease;
}

.edit:hover::before,
.delete:hover::before {
  left: 100%;
}

/* Soft Glow Shadow */
.edit:hover {
  box-shadow: 0 4px 15px rgba(76, 175, 80, 0.4);
}

.delete:hover {
  box-shadow: 0 4px 15px rgba(244, 67, 54, 0.4);
}
}
  </style>
</head>
<body>
  <div class="wrapper">
    <?php include "vendor_sidebar.php"; ?>
    <div class="main-content">
      <h1>Manage Your Dishes</h1>
      <table>
        <thead>
          <tr>
            <th>Dish</th>
            <th>Category</th>
            <th>Diet</th>
            <th>Half</th>
            <th>Full</th>
            <th>Prep</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($dish = $dishes->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($dish['name']) ?></td>
              <td><?= htmlspecialchars($dish['category']) ?></td>
              <td><?= htmlspecialchars($dish['diet_type']) ?></td>
              <td>₹<?= $dish['price_half'] ?></td>
              <td>₹<?= $dish['price_full'] ?></td>
              <td><?= htmlspecialchars($dish['prep_time']) ?></td>
              <td>
                <a href="edit_dish.php?id=<?= $dish['id'] ?>" class="action-btn edit">Edit</a>
                <a href="delete_dish.php?id=<?= $dish['id'] ?>" class="action-btn delete" onclick="return confirm('Delete this dish?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
