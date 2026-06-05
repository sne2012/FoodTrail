<?php 
session_start();
include "db.php";

// Agar sirf admin ko access dena ho to yaha session check kar sakte ho
// if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true){
//     header("Location: login.php");
//     exit;
// }

// Vendors count
$vendors = $conn->query("SELECT COUNT(*) as total FROM vendors");
$vendor_count = $vendors->fetch_assoc()['total'];

// Customers count
$customers = $conn->query("SELECT COUNT(*) as total FROM customers");
$customer_count = $customers->fetch_assoc()['total'];

// Orders count
$orders = $conn->query("SELECT COUNT(*) as total FROM orders");
$order_count = $orders->fetch_assoc()['total'];

// Total Revenue
$revenue = $conn->query("SELECT SUM(amount) as total FROM orders WHERE status='paid'");
$revenue_total = $revenue->fetch_assoc()['total'] ?? 0;

// Recent 5 orders
$recent_orders = $conn->query("
    SELECT o.id, c.username, o.amount, o.status, o.created_at 
    FROM orders o 
    JOIN customers c ON o.customer_id = c.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");

// Orders per day (last 7 days)
$order_data = $conn->query("
    SELECT DATE(created_at) as day, COUNT(*) as total 
    FROM orders 
    WHERE created_at >= NOW() - INTERVAL 7 DAY 
    GROUP BY DATE(created_at)
");
$chart_labels = [];
$chart_values = [];
while($row = $order_data->fetch_assoc()) {
    $chart_labels[] = $row['day'];
    $chart_values[] = $row['total'];
}

// Top 5 vendors by sales
$top_vendors = $conn->query("
    SELECT v.name, SUM(o.amount) as total_sales 
    FROM orders o 
    JOIN vendors v ON o.customer_id = v.id 
    WHERE o.status='paid' 
    GROUP BY v.id 
    ORDER BY total_sales DESC 
    LIMIT 5
");
$vendor_labels = [];
$vendor_sales = [];
while($row = $top_vendors->fetch_assoc()) {
    $vendor_labels[] = $row['name'];
    $vendor_sales[] = $row['total_sales'];
}

// ✅ Top dishes by rating (avg rating + total reviews)
$dish_ratings = $conn->query("
    SELECT d.name, ROUND(AVG(r.rating),1) as avg_rating, COUNT(r.id) as total_reviews
    FROM reviews r
    JOIN dishes d ON r.dish_id = d.id
    GROUP BY d.id
    ORDER BY avg_rating DESC
    LIMIT 5
");
$dish_labels = [];
$dish_avg_ratings = [];
$dish_review_counts = [];
while($row = $dish_ratings->fetch_assoc()) {
    $dish_labels[] = $row['name'];
    $dish_avg_ratings[] = $row['avg_rating'];
    $dish_review_counts[] = $row['total_reviews'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include "sidebar.php"; ?>

  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f8f9fa;
    }
    .sidebar {
      height: 100vh;
      background: #343a40;
      color: white;
      padding-top: 20px;
      position: fixed;
      width: 220px;
    }
    .sidebar a {
      color: #adb5bd;
      text-decoration: none;
      display: block;
      padding: 12px 20px;
      border-radius: 6px;
      margin: 4px 0;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #495057;
      color: #fff;
    }
    .content {
      margin-left: 240px;
      padding: 20px;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .table th, .table td {
      vertical-align: middle;
    }
  </style>
</head>
<body>

  <!-- Main Content -->
  <div class="content">
    <h2 class="mb-4">Dashboard Overview</h2>

    <!-- Top Metrics -->
    <div class="row">
      <div class="col-md-3 mb-4">
        <div class="card text-center bg-light">
          <div class="card-body">
            <h6>Total Vendors</h6>
            <h2 class="text-primary"><?php echo $vendor_count; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="card text-center bg-light">
          <div class="card-body">
            <h6>Total Customers</h6>
            <h2 class="text-success"><?php echo $customer_count; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="card text-center bg-light">
          <div class="card-body">
            <h6>Total Orders</h6>
            <h2 class="text-warning"><?php echo $order_count; ?></h2>
          </div>
        </div>
      </div>
      <div class="col-md-3 mb-4">
        <div class="card text-center bg-light">
          <div class="card-body">
            <h6>Total Revenue</h6>
            <h2 class="text-danger">₹<?php echo number_format($revenue_total, 2); ?></h2>
          </div>
        </div>
      </div>
    </div>

    <!-- Chart + Recent Orders -->
    <div class="row">
      <div class="col-md-8 mb-4">
        <div class="card p-4">
          <h5 class="mb-3">Orders in Last 7 Days</h5>
          <canvas id="ordersChart" height="150"></canvas>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card p-3">
          <h5 class="mb-3">Recent Orders</h5>
          <table class="table table-sm table-bordered">
            <thead>
              <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Amt</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = $recent_orders->fetch_assoc()): ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td>₹<?php echo $row['amount']; ?></td>
                <td>
                  <span class="badge 
                    <?php echo $row['status']=='paid'?'bg-success':($row['status']=='pending'?'bg-warning text-dark':'bg-danger'); ?>">
                    <?php echo ucfirst($row['status']); ?>
                  </span>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Top Vendors -->
    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="card p-4">
          <h5 class="mb-3">Top Vendors by Sales</h5>
          <canvas id="vendorsChart" height="120"></canvas>
        </div>
      </div>

      <!-- ✅ Dish Ratings Chart -->
      <div class="col-md-6 mb-4">
        <div class="card p-4">
          <h5 class="mb-3">Top Dishes by Ratings</h5>
          <canvas id="ratingsChart" height="120"></canvas>
        </div>
      </div>
    </div>

  </div>

  <script>
    // Orders line chart
    const ctx = document.getElementById('ordersChart');
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [{
          label: 'Orders',
          data: <?php echo json_encode($chart_values); ?>,
          fill: true,
          borderColor: 'rgb(54, 162, 235)',
          backgroundColor: 'rgba(54, 162, 235, 0.2)',
          tension: 0.3,
          borderWidth: 2,
          pointBackgroundColor: 'rgb(54,162,235)'
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });

    // Top Vendors bar chart
    const ctx2 = document.getElementById('vendorsChart');
    new Chart(ctx2, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($vendor_labels); ?>,
        datasets: [{
          label: 'Total Sales (₹)',
          data: <?php echo json_encode($vendor_sales); ?>,
          backgroundColor: 'rgba(255, 99, 132, 0.6)',
          borderColor: 'rgba(255, 99, 132, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
      }
    });

    // ✅ Dish Ratings chart
    const ctx3 = document.getElementById('ratingsChart');
    new Chart(ctx3, {
      type: 'bar',
      data: {
        labels: <?php echo json_encode($dish_labels); ?>,
        datasets: [{
          label: 'Avg Rating',
          data: <?php echo json_encode($dish_avg_ratings); ?>,
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, max: 5 }
        }
      }
    });
  </script>

</body>
</html>
