<?php
session_start();
include "db.php";

if (!isset($_SESSION['vendor_id'])) {
  header("Location: vendor_login.html");
  exit();
}

$vendor_id = $_SESSION['vendor_id'];

// Fetch vendor details
$stmt = $conn->prepare("SELECT * FROM vendors WHERE id = ?");
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$vendor = $stmt->get_result()->fetch_assoc();

// Fetch vendor dishes
$dish_stmt = $conn->prepare("SELECT * FROM dishes WHERE vendor_id = ?");
$dish_stmt->bind_param("i", $vendor_id);
$dish_stmt->execute();
$dishes = $dish_stmt->get_result();

// -------- Stats for charts --------

// Total orders & revenue
$order_stmt = $conn->prepare("
  SELECT COUNT(DISTINCT o.id) as total_orders, 
         SUM(oi.price * oi.qty) as revenue
  FROM orders o
  JOIN order_items oi ON o.id = oi.order_id
  JOIN dishes d ON oi.dish_id = d.id
  WHERE d.vendor_id = ?
");
$order_stmt->bind_param("i", $vendor_id);
$order_stmt->execute();
$order_stats = $order_stmt->get_result()->fetch_assoc();

// Avg rating
$rating_stmt = $conn->prepare("
  SELECT AVG(r.rating) as avg_rating 
  FROM reviews r 
  JOIN dishes d ON r.dish_id = d.id 
  WHERE d.vendor_id=?
");
$rating_stmt->bind_param("i", $vendor_id);
$rating_stmt->execute();
$rating_stats = $rating_stmt->get_result()->fetch_assoc();

// Active dishes
$active_stmt = $conn->prepare("SELECT COUNT(*) as active_dishes FROM dishes WHERE vendor_id=? AND availability=1");
$active_stmt->bind_param("i", $vendor_id);
$active_stmt->execute();
$active_dishes = $active_stmt->get_result()->fetch_assoc();

// Monthly revenue trend
$trend_stmt = $conn->prepare("
  SELECT DATE_FORMAT(o.created_at, '%b') as month, 
         SUM(oi.price * oi.qty) as revenue 
  FROM orders o
  JOIN order_items oi ON o.id = oi.order_id
  JOIN dishes d ON oi.dish_id = d.id
  WHERE d.vendor_id = ?
  GROUP BY MONTH(o.created_at)
  ORDER BY MONTH(o.created_at)
");
$trend_stmt->bind_param("i", $vendor_id);
$trend_stmt->execute();
$trend = $trend_stmt->get_result();
$trend_data = [];
while ($row = $trend->fetch_assoc()) {
    $trend_data[] = $row;
}

// Top dishes by order count
$top_stmt = $conn->prepare("
  SELECT d.name, COUNT(oi.id) as total_orders 
  FROM order_items oi
  JOIN dishes d ON oi.dish_id = d.id 
  WHERE d.vendor_id=?
  GROUP BY d.id 
  ORDER BY total_orders DESC 
  LIMIT 5
");
$top_stmt->bind_param("i", $vendor_id);
$top_stmt->execute();
$top_dishes = $top_stmt->get_result();
$top_dish_names = [];
$top_dish_orders = [];
while ($row = $top_dishes->fetch_assoc()) {
    $top_dish_names[] = $row['name'];
    $top_dish_orders[] = $row['total_orders'];
}

// ---------- New Charts Data ----------

// Orders by Delivery Status
$delivery_stmt = $conn->prepare("
  SELECT o.delivery_status, COUNT(*) AS count
  FROM orders o
  JOIN order_items oi ON o.id = oi.order_id
  JOIN dishes d ON oi.dish_id = d.id
  WHERE d.vendor_id=?
  GROUP BY o.delivery_status
");
$delivery_stmt->bind_param("i", $vendor_id);
$delivery_stmt->execute();
$delivery_res = $delivery_stmt->get_result();
$delivery_labels = [];
$delivery_counts = [];
while($row = $delivery_res->fetch_assoc()){
    $delivery_labels[] = $row['delivery_status'];
    $delivery_counts[] = $row['count'];
}

// Payment Method Distribution
$payment_stmt = $conn->prepare("
  SELECT o.payment_method, COUNT(*) AS count
  FROM orders o
  JOIN order_items oi ON o.id = oi.order_id
  JOIN dishes d ON oi.dish_id = d.id
  WHERE d.vendor_id=?
  GROUP BY o.payment_method
");
$payment_stmt->bind_param("i", $vendor_id);
$payment_stmt->execute();
$payment_res = $payment_stmt->get_result();
$payment_labels = [];
$payment_counts = [];
while($row = $payment_res->fetch_assoc()){
    $payment_labels[] = $row['payment_method'];
    $payment_counts[] = $row['count'];
}

// Ratings Distribution
$rating_dist_stmt = $conn->prepare("
  SELECT r.rating, COUNT(*) AS count
  FROM reviews r
  JOIN dishes d ON r.dish_id = d.id
  WHERE d.vendor_id=?
  GROUP BY r.rating
  ORDER BY r.rating DESC
");
$rating_dist_stmt->bind_param("i", $vendor_id);
$rating_dist_stmt->execute();
$rating_dist_res = $rating_dist_stmt->get_result();
$rating_labels = [];
$rating_counts = [];
while($row = $rating_dist_res->fetch_assoc()){
    $rating_labels[] = $row['rating'];
    $rating_counts[] = $row['count'];
}

// Top Customers by Orders
$top_cust_stmt = $conn->prepare("
  SELECT o.customer_id, COUNT(oi.id) AS total_orders
  FROM orders o
  JOIN order_items oi ON o.id = oi.order_id
  JOIN dishes d ON oi.dish_id = d.id
  WHERE d.vendor_id=?
  GROUP BY o.customer_id
  ORDER BY total_orders DESC
  LIMIT 5
");
$top_cust_stmt->bind_param("i", $vendor_id);
$top_cust_stmt->execute();
$top_cust_res = $top_cust_stmt->get_result();
$top_cust_labels = [];
$top_cust_counts = [];
while($row = $top_cust_res->fetch_assoc()){
    $top_cust_labels[] = 'Customer '.$row['customer_id'];
    $top_cust_counts[] = $row['total_orders'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Vendor Dashboard - TasteTrail</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="vendor_style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 20px;
      margin: 20px 0;
    }
    .stats-card, .chart-card {
      background: rgba(46, 44, 44, 0.4);
      border-radius: 15px;
      padding: 20px;
      color: #fff;
      text-align: center;
      box-shadow: 0 4px 20px rgba(0,0,0,0.2);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,0.1);
    }
    .chart-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      margin: 20px 0;
    }
  </style>
</head>
<body>
  <div class="wrapper">
    <?php include "vendor_sidebar.php"; ?>
    <div class="main-content">
      <div class="vendor-header">
        <img src="<?= htmlspecialchars($vendor['photo']) ?>" alt="Vendor" class="vendor-photo" />
        <div>
          <h1>Hello, <?= htmlspecialchars($vendor['name']) ?> Hello</h1>
          <p>Email: <?= htmlspecialchars($vendor['email']) ?> | Phone: <?= htmlspecialchars($vendor['phone']) ?></p>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="stats-grid">
        <div class="stats-card">
          <h5>Total Orders</h5>
          <h2><?= $order_stats['total_orders'] ?? 0 ?></h2>
        </div>
        <div class="stats-card">
          <h5>Total Revenue</h5>
          <h2>₹<?= $order_stats['revenue'] ?? 0 ?></h2>
        </div>
        <div class="stats-card">
          <h5>Average Rating</h5>
          <h2><?= $rating_stats['avg_rating'] ? round($rating_stats['avg_rating'],1) : 0 ?>/5 ⭐</h2>
        </div>
        <div class="stats-card">
          <h5>Active Dishes</h5>
          <h2><?= $active_dishes['active_dishes'] ?? 0 ?></h2>
        </div>
      </div>

      <!-- Charts -->
      <div class="chart-grid">
        <div class="chart-card">
          <h5>Monthly Revenue Trend</h5>
          <canvas id="revenueChart"></canvas>
        </div>
        <div class="chart-card">
          <h5>Top 5 Dishes</h5>
          <canvas id="topDishChart"></canvas>
        </div>
        <div class="chart-card">
          <h5>Orders by Delivery Status</h5>
          <canvas id="deliveryChart"></canvas>
        </div>
        <div class="chart-card">
          <h5>Payment Method Distribution</h5>
          <canvas id="paymentChart"></canvas>
        </div>
        <div class="chart-card">
          <h5>Ratings Distribution</h5>
          <canvas id="ratingsChart"></canvas>
        </div>
        <div class="chart-card">
          <h5>Top Customers</h5>
          <canvas id="topCustomerChart"></canvas>
        </div>
      </div>

      <!-- Your Dishes Section -->
      <h2 class="section-title">Your Dishes</h2>
      <div class="dish-grid">
        <?php while ($dish = $dishes->fetch_assoc()): ?>
          <div class="dish-card">
            <div class="dish-badge"><?= htmlspecialchars($dish['category']) ?></div>
            <div class="dish-emoji"><?= $dish['diet_type'] === 'Veg' ? '🌿' : ($dish['diet_type'] === 'Non-Veg' ? '🍖' : '🌱') ?></div>
            <img src="images/<?= htmlspecialchars($dish['image']) ?>" alt="Dish Image">
            <div class="dish-details">
              <h3><?= htmlspecialchars($dish['name']) ?></h3>
              <p><?= htmlspecialchars($dish['description']) ?></p>
              <p><strong>₹<?= $dish['price_half'] ?></strong> Half | <strong>₹<?= $dish['price_full'] ?></strong> Full</p>
              <p>Prep: <?= htmlspecialchars($dish['prep_time']) ?> | Qty: <?= htmlspecialchars($dish['quantity']) ?></p>
              <p>Cuisine: <?= htmlspecialchars($dish['cuisine']) ?></p>
              <p>Added on: <?= date('d M Y', strtotime($dish['created_at'])) ?></p>
            </div>
            <div class="dish-footer">
              <label class="switch">
                <input type="checkbox" <?= $dish['availability'] ? 'checked' : '' ?> onchange="toggleAvailability(<?= $dish['id'] ?>)">
                <span class="slider"></span>
              </label>
              <div class="dish-actions">
                <a href="vendor_dish_reviews.php?dish_id=<?= $dish['id'] ?>" title="View Reviews"><i class="fas fa-star" style="color:#f39c12;"></i></a>
                <a href="edit_dish.php?id=<?= $dish['id'] ?>" title="Edit"><i class="fas fa-edit"></i></a>
                <a href="delete_dish.php?id=<?= $dish['id'] ?>" title="Delete" onclick="return confirm('Delete this dish?')"><i class="fas fa-trash-alt"></i></a>
              </div>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>

<script>
function toggleAvailability(dishId) {
  fetch('toggle_availability.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'id=' + dishId
  }).then(res => res.text()).then(msg => console.log(msg));
}

// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
new Chart(revenueCtx, {
  type: 'line',
  data: {
    labels: <?= json_encode(array_column($trend_data, 'month')) ?>,
    datasets: [{
      label: 'Revenue (₹)',
      data: <?= json_encode(array_column($trend_data, 'revenue')) ?>,
      borderColor: '#9bf568ff',
      backgroundColor: '#c4f1c633',
      fill: true
    }]
  }
});

// Top Dish Chart
const dishCtx = document.getElementById('topDishChart').getContext('2d');
new Chart(dishCtx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($top_dish_names) ?>,
    datasets: [{
      label: 'Orders',
      data: <?= json_encode($top_dish_orders) ?>,
      backgroundColor: '#7af3acff'
    }]
  }
});

// Orders by Delivery Status
const deliveryCtx = document.getElementById('deliveryChart').getContext('2d');
new Chart(deliveryCtx, {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($delivery_labels) ?>,
    datasets: [{
      label: 'Orders',
      data: <?= json_encode($delivery_counts) ?>,
      backgroundColor: ['#083d01ff','#0f7c3cff','#03aa3bff','#03b41bff','#43fa6bff']
    }]
  }
});

// Payment Method Distribution
const paymentCtx = document.getElementById('paymentChart').getContext('2d');
new Chart(paymentCtx, {
  type: 'doughnut',
  data: {
    labels: <?= json_encode($payment_labels) ?>,
    datasets: [{
      label: 'Orders',
      data: <?= json_encode($payment_counts) ?>,
      backgroundColor: ['#90f576ff','#4df33eff']
    }]
  }
});

// Ratings Distribution
const ratingsCtx = document.getElementById('ratingsChart').getContext('2d');
new Chart(ratingsCtx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($rating_labels) ?>,
    datasets: [{
      label: 'Ratings Count',
      data: <?= json_encode($rating_counts) ?>,
      backgroundColor: '#6ff854ff'
    }]
  },
  options: {
    scales: { y: { beginAtZero: true } }
  }
});

// Top Customers Chart
const custCtx = document.getElementById('topCustomerChart').getContext('2d');
new Chart(custCtx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($top_cust_labels) ?>,
    datasets: [{
      label: 'Orders',
      data: <?= json_encode($top_cust_counts) ?>,
      backgroundColor: '#86f58fff'
    }]
  },
  options: {
    scales: { y: { beginAtZero: true } }
  }
});
</script>
</body>
</html>
