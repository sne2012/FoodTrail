<?php
session_start();
include "db.php";

// Vendor login check
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.html");
    exit;
}

$vendor_id = $_SESSION['vendor_id'];
$dish_id   = isset($_GET['dish_id']) ? (int)$_GET['dish_id'] : 0;

// Fetch dish
$stmt = $conn->prepare("SELECT * FROM dishes WHERE id=? AND vendor_id=?");
$stmt->bind_param("ii", $dish_id, $vendor_id);
$stmt->execute();
$dish = $stmt->get_result()->fetch_assoc();

if (!$dish) {
    die("Dish not found or unauthorized.");
}

// Fetch reviews
$rev_stmt = $conn->prepare("
    SELECT r.*, c.username 
    FROM reviews r
    JOIN customers c ON r.customer_id = c.id
    WHERE r.dish_id=?
    ORDER BY r.created_at DESC
");
$rev_stmt->bind_param("i", $dish_id);
$rev_stmt->execute();
$reviews = $rev_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reviews - <?= htmlspecialchars($dish['name']) ?></title>
<link rel="stylesheet" href="vendor_style.css">
<style>
.review-item { border-bottom:1px solid #eeeeeeff; padding:10px 0; }
.review-item b { color: #6ae79aff; }
.review-item .rating { color:#f39c12; margin-left:5px; }
.review-item .date { color:#888; font-size:0.9em; margin-left:5px; }
.review-item .reply { margin-left:20px; margin-top:6px; border-left:3px solid #27ae60; padding-left:10px; font-style:italic; color:#27ae60; }
.review-item form { margin-top:8px; display:flex; gap:10px; align-items:center; }
.review-item input[type=text] { flex:1; padding:6px 8px; border-radius:4px; border:1px solid #ccc; }
.review-item button { padding:6px 12px; border:none; background:#27ae60; color:#fff; border-radius:4px; cursor:pointer; }
.review-item button:hover { background:#2ecc71; }
.vendor-dish-info { border-bottom:1px solid #ccc; padding-bottom:10px; margin-bottom:15px; }
</style>
</head>
<body>
<div class="wrapper">
    <?php include "vendor_sidebar.php"; ?>
    <div class="main-content">
        <h2>Reviews for: <?= htmlspecialchars($dish['name']) ?></h2>
        <div class="vendor-dish-info">
            <p><strong>Category:</strong> <?= htmlspecialchars($dish['category']) ?> | 
               <strong>Price:</strong> ₹<?= $dish['price_full'] ?> Full / ₹<?= $dish['price_half'] ?> Half</p>
            <p><?= htmlspecialchars($dish['description']) ?></p>
        </div>

        <?php if ($reviews->num_rows === 0): ?>
            <p>No reviews yet.</p>
        <?php else: ?>
            <?php while ($rev = $reviews->fetch_assoc()): ?>
                <div class="review-item">
                    <b><?= htmlspecialchars($rev['username']) ?></b>
                    <span class="rating">★ <?= $rev['rating'] ?>/5</span>
                    <span class="date">(<?= date('d M Y H:i', strtotime($rev['created_at'])) ?>)</span>
                    <p><?= htmlspecialchars($rev['comment']) ?></p>

                    <?php if (!empty($rev['vendor_reply'])): ?>
                        <div class="reply">
                            <b>Vendor Reply:</b> <?= htmlspecialchars($rev['vendor_reply']) ?>
                        </div>
                    <?php else: ?>
                        <form action="reply_review.php" method="POST">
                            <input type="hidden" name="review_id" value="<?= $rev['id'] ?>">
                            <input type="hidden" name="dish_id" value="<?= $dish['id'] ?>">
                            <input type="text" name="reply" placeholder="Type your reply..." required>
                            <button type="submit">Reply</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
