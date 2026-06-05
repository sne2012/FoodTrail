<?php
session_start();
include "db.php";

// Optional: Admin check
// if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true){
//     header("Location: login.php"); exit;
// }

// Fetch all reviews with dish & customer info
$sql = "
SELECT r.id AS review_id, r.rating, r.comment, r.vendor_reply, r.created_at,
       d.id AS dish_id, d.name AS dish_name,
       c.username
FROM reviews r
JOIN dishes d ON r.dish_id = d.id
JOIN customers c ON r.customer_id = c.id
ORDER BY r.created_at DESC
";
$reviews = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Reviews - All Dishes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body { font-family:'Segoe UI',sans-serif; background:#f8f9fa; }
.sidebar { height:100vh; background:#343a40; color:white; position:fixed; width:220px; padding-top:20px; }
.sidebar a { color:#adb5bd; display:block; padding:12px 20px; border-radius:6px; margin:4px 0; text-decoration:none; }
.sidebar a:hover, .sidebar a.active { background:#495057; color:#fff; }
.content { margin-left:240px; padding:20px; }
.table-card { background:#fff; border-radius:12px; box-shadow:0 3px 10px rgba(0,0,0,0.1); padding:15px; }
.review-star { color: gold; font-size:18px; cursor:pointer; }
</style>
</head>
<body>
<?php include "sidebar.php"; ?>
<div class="content">
    <h2>All Reviews</h2>
    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Dish</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Vendor Reply</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($reviews->num_rows > 0): ?>
                        <?php while($r = $reviews->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['username']) ?></td>
                            <td>
                                <a href="admin_dish_reviews.php?dish_id=<?= $r['dish_id'] ?>" class="text-decoration-none">
                                    <?= htmlspecialchars($r['dish_name']) ?>
                                </a>
                            </td>
                            <td>
                                <span class="review-star" onclick="window.location.href='admin_dish_reviews.php?dish_id=<?= $r['dish_id'] ?>'">
                                    <?= str_repeat('★', $r['rating']) . str_repeat('☆', 5 - $r['rating']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($r['comment']) ?></td>
                            <td><?= htmlspecialchars($r['vendor_reply'] ?? '-') ?></td>
                            <td><?= date("d M Y, h:i A", strtotime($r['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-inbox"></i> No reviews yet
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
