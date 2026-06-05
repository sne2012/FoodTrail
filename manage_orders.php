<?php
session_start();
include "db.php";

// Agar sirf admin ko access dena hai to:
// if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true){
//     header("Location: login.php");
//     exit;
// }

// Filters
$search = $_GET['search'] ?? '';
$payment_method = $_GET['payment_method'] ?? '';
$status = $_GET['status'] ?? '';
$delivery_status = $_GET['delivery_status'] ?? '';

$conditions = [];
$params = [];
$types = "";

// Search filter (ID, Name, Phone)
if (!empty($search)) {
    $conditions[] = "(id LIKE ? OR name LIKE ? OR phone LIKE ?)";
    $s = "%$search%";
    $params[] = $s; $params[] = $s; $params[] = $s;
    $types .= "sss";
}

// Payment method filter
if (!empty($payment_method)) {
    $conditions[] = "payment_method = ?";
    $params[] = $payment_method;
    $types .= "s";
}

// Payment status filter
if (!empty($status)) {
    $conditions[] = "status = ?";
    $params[] = $status;
    $types .= "s";
}

// Delivery status filter
if (!empty($delivery_status)) {
    $conditions[] = "delivery_status = ?";
    $params[] = $delivery_status;
    $types .= "s";
}

// Final query
$sql = "SELECT * FROM orders";
if (count($conditions) > 0) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$sql .= " ORDER BY created_at DESC";

// Run query
if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $orders = $stmt->get_result();
} else {
    $orders = $conn->query($sql);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <?php include "sidebar.php"; ?>
 

  <meta charset="UTF-8">
  <title>Manage Orders - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; }
    .sidebar {
      height: 100vh; background: #343a40; color: white;
      padding-top: 20px; position: fixed; width: 220px;
    }
    .sidebar a {
      color: #adb5bd; text-decoration: none;
      display: block; padding: 12px 20px; border-radius: 6px; margin: 4px 0;
    }
    .sidebar a:hover, .sidebar a.active { background: #495057; color: #fff; }
    .content { margin-left: 240px; padding: 20px; }
    .filter-box { background: #fff; padding: 18px; border-radius: 12px;
                  box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
    .table-card { background: #fff; border-radius: 12px;
                  box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
    table thead { background: #343a40; color: #fff; }
    td, th { vertical-align: middle; }
    .badge { font-size: 0.85rem; padding: 6px 10px; }
  </style>
</head>
<body>

   
  <!-- Main Content -->
  <div class="content">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2> Manage Orders</h2>
      <a href="export_orders.php" class="btn btn-success">
        <i class="bi bi-download"></i> Export CSV
      </a>
    </div>

    <!-- Filter/Search -->
    <div class="filter-box mb-4">
      <form method="get" class="row g-3">
        <div class="col-md-3">
          <input type="text" name="search" class="form-control" 
                 placeholder="🔍 Search Order ID, Name, Phone" 
                 value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <div class="col-md-2">
          <select name="payment_method" class="form-select">
            <option value="">Payment Method</option>
            <option value="Online" <?php if($payment_method=="Online") echo "selected"; ?>>Online</option>
            <option value="COD" <?php if($payment_method=="COD") echo "selected"; ?>>Cash on Delivery</option>
          </select>
        </div>
        <div class="col-md-2">
          <select name="status" class="form-select">
            <option value="">Payment Status</option>
            <option value="paid" <?php if($status=="paid") echo "selected"; ?>>Paid</option>
            <option value="pending" <?php if($status=="pending") echo "selected"; ?>>Pending</option>
            <option value="failed" <?php if($status=="failed") echo "selected"; ?>>Failed</option>
          </select>
        </div>
        <div class="col-md-2">
          <select name="delivery_status" class="form-select">
            <option value="">Delivery Status</option>
            <option value="Placed" <?php if($delivery_status=="Placed") echo "selected"; ?>>Placed</option>
            <option value="Preparing" <?php if($delivery_status=="Preparing") echo "selected"; ?>>Preparing</option>
            <option value="Out for Delivery" <?php if($delivery_status=="Out for Delivery") echo "selected"; ?>>On the Way</option>
            <option value="Delivered" <?php if($delivery_status=="Delivered") echo "selected"; ?>>Delivered</option>
            <option value="Cancelled" <?php if($delivery_status=="Cancelled") echo "selected"; ?>>Cancelled</option>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100">
            <i class="bi bi-funnel-fill"></i> Filter
          </button>
        </div>
      </form>
    </div>

    <!-- Orders Table -->
    <div class="table-card p-3">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th>Customer</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Amount</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Delivery</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php if($orders && $orders->num_rows > 0): ?>
              <?php while($row = $orders->fetch_assoc()): ?>
              <tr>
                <td>#<?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['address']); ?></td>
                <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                <td><?php echo $row['payment_method']; ?></td>
                <td>
                  <?php if($row['status'] == 'paid'): ?>
                    <span class="badge bg-success">Paid</span>
                  <?php elseif($row['status'] == 'failed'): ?>
                    <span class="badge bg-danger">Failed</span>
                  <?php else: ?>
                    <span class="badge bg-warning text-dark">Pending</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php 
                  $ds = strtolower($row['delivery_status']);
                  if($ds == 'placed'): ?>
                    <span class="badge bg-primary">Placed</span>
                  <?php elseif($ds == 'preparing'): ?>
                    <span class="badge bg-info text-dark">Preparing</span>
                  <?php elseif($ds == 'out for delivery'): ?>
                    <span class="badge bg-warning text-dark">On the Way</span>
                  <?php elseif($ds == 'delivered'): ?>
                    <span class="badge bg-success">Delivered</span>
                  <?php else: ?>
                    <span class="badge bg-danger">Cancelled</span>
                  <?php endif; ?>
                </td>
                <td><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
              </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="9" class="text-center text-muted py-4">
                  <i class="bi bi-inbox"></i> No orders found
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</body>
</html>
