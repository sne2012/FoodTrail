<?php
session_start();
include "db.php";

// Optional: Only admin access
// if(!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true){
//     header("Location: login.php"); exit;
// }

// Fetch all reviews with dish info and customer
$sql = "
SELECT r.*, c.username, d.name AS dish_name, d.image AS dish_image
FROM reviews r
JOIN customers c ON r.customer_id = c.id
JOIN dishes d ON r.dish_id = d.id
ORDER BY r.created_at DESC
";
$reviews = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Reviews - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background:#f8f9fa; }
.review-card { background:#fff; border-radius:12px; padding:15px; margin-bottom:15px; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
.review-card img { width:80px; height:80px; object-fit:cover; border-radius:8px; margin-right:15px; }
.review-header { display:flex; align-items:center; margin-bottom:10px; }
.review-header h5 { margin:0; }
.rating { color:gold; margin-left:10px; font-size:18px; }
.reply { background:#e0f7e9; padding:10px; border-radius:8px; margin-top:8px; }
</style>
</head>
<body>
<div class="container mt-4">
<h2> All Reviews</h2>

<?php if($reviews && $reviews->num_rows > 0): ?>
    <?php while($r = $reviews->fetch_assoc()): ?>
        <div class="review-card">
            <div class="review-header">
                <img src="images/<?= htmlspecialchars($r['dish_image']) ?>" alt="<?= htmlspecialchars($r['dish_name']) ?>">
                <div>
                    <h5><?= htmlspecialchars($r['dish_name']) ?></h5>
                    <small>by <?= htmlspecialchars($r['username']) ?> on <?= date("d M Y, h:i A", strtotime($r['created_at'])) ?></small>
                </div>
                <div class="rating">
                    <?php for($i=1;$i<=5;$i++): ?>
                        <i class="fa fa-star" style="color:<?= ($i <= $r['rating']) ? 'gold':'#ccc' ?>;"></i>
                    <?php endfor; ?>
                </div>
            </div>
            <p><?= htmlspecialchars($r['comment']) ?></p>
            <?php if(!empty($r['vendor_reply'])): ?>
                <div class="reply"><b>Vendor Reply:</b> <?= htmlspecialchars($r['vendor_reply']) ?></div>
            <?php endif; ?>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>No reviews yet.</p>
<?php endif; ?>
</div>
</body>
</html>
