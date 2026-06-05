<?php
include "../db.php";

// Get blog ID from URL
if(!isset($_GET['id'])) {
    die("Blog ID missing.");
}
$id = (int)$_GET['id'];

// Fetch blog from DB
$stmt = $conn->prepare("SELECT b.*, c.name as category_name, a.username as author_name 
                        FROM blogs b 
                        LEFT JOIN blog_categories c ON b.category_id = c.id 
                        LEFT JOIN admins a ON b.author_id = a.id 
                        WHERE b.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$blog = $stmt->get_result()->fetch_assoc();

if(!$blog) {
    die("Blog not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($blog['title']) ?> - FlavorFindr</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
    --accent: #4caf50;
    --card-bg: #fff;
    --card-shadow: rgba(0,0,0,0.08);
}
body {
    font-family:'Poppins',sans-serif;
    margin:0;
    background:#f8f9fa;
    color:#222;
    transition:0.3s;
}
body.dark-mode {
    background:#111;
    color:#f5f5f5;
}
body.dark-mode .card {
    background:#232323;
    box-shadow:0 6px 20px rgba(0,0,0,0.6);
}
body.dark-mode h1,h2,h3 {color:#fff;}
body.dark-mode .meta {color:#bbb;}
body.dark-mode .content {color:#ccc;}
header {
    padding:15px 20px;
    background:var(--accent);
    color:#fff;
    font-size:18px;
    font-weight:600;
    display:flex;
    align-items:center;
    justify-content:space-between;
}
header button {
    background:#fff;
    color:var(--accent);
    border:none;
    padding:6px 12px;
    border-radius:8px;
    cursor:pointer;
    font-weight:500;
    transition:0.3s;
}
header button:hover {opacity:0.85;}
main.wrap {
    padding:20px;
    max-width:900px;
    margin:0 auto;
}
.card {
    background: var(--card-bg);
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 6px 20px var(--card-shadow);
    transition:transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}
.card img {
    width:100%;
    max-height:450px;
    object-fit:cover;
}
.card-body {padding:20px;}
.card-body h1 {margin:0 0 12px 0;font-size:32px;color:#222;transition:color 0.3s;}
.card-body .meta {font-size:14px;color:#555;margin-bottom:16px;transition:color 0.3s;}
.card-body .content {font-size:16px;line-height:1.8;color:#444;transition:color 0.3s;}
#theme-toggle {
    position:fixed; bottom:20px; right:20px;
    padding:12px 16px; border:none; border-radius:50%;
    background:var(--accent); color:#fff; font-size:18px;
    cursor:pointer; box-shadow:0 4px 12px rgba(0,0,0,0.2); transition:0.3s;
}
#theme-toggle:hover {
    transform:translateY(-2px); box-shadow:0 6px 16px rgba(0,0,0,0.3);
}
</style>
</head>
<body>

<header>
    <span>FlavorFindr Blog</span>
    <button onclick="history.back()"><i class="fas fa-arrow-left"></i> Back</button>
</header>

<main class="wrap">
    <div class="card">
        <?php if($blog['featured_image'] && file_exists('../images/'.$blog['featured_image'])): ?>
            <img src="../images/<?= htmlspecialchars($blog['featured_image']) ?>" alt="<?= htmlspecialchars($blog['title']) ?>">
        <?php endif; ?>
        <div class="card-body">
            <h1><?= htmlspecialchars($blog['title']) ?></h1>
            <div class="meta">
                Category: <?= htmlspecialchars($blog['category_name'] ?: 'Others') ?> |
                Author: <?= htmlspecialchars($blog['author_name'] ?: 'Admin') ?> |
                Created at: <?= date("d M Y", strtotime($blog['created_at'])) ?>
            </div>
            <div class="content"><?= $blog['content'] ?></div>
        </div>
    </div>
</main>

<button id="theme-toggle"><i class="fas fa-moon"></i></button>

<script>
// Theme toggle
const themeBtn = document.getElementById('theme-toggle');
const themeIcon = themeBtn.querySelector('i');
const savedTheme = localStorage.getItem('theme') || 'light';
if(savedTheme === 'dark'){document.body.classList.add('dark-mode'); themeIcon.classList.replace('fa-moon','fa-sun');}
themeBtn.addEventListener('click', ()=>{
    document.body.classList.toggle('dark-mode');
    if(document.body.classList.contains('dark-mode')){
        themeIcon.classList.replace('fa-moon','fa-sun'); localStorage.setItem('theme','dark');
    } else {
        themeIcon.classList.replace('fa-sun','fa-moon'); localStorage.setItem('theme','light');
    }
});
</script>

</body>
</html>
