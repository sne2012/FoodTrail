<?php
session_start();
include "db.php";

// Handle file upload
$msg = "";
if(isset($_POST['submit'])) {
    $title = $_POST['title'];
    $category = $_POST['category'];

    $file = $_FILES['image'];
    $filename = time() . '_' . $file['name'];
    $targetDir = 'images/gallery/';

    // Create folder if it doesn't exist
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $target = $targetDir . $filename;

    if(move_uploaded_file($file['tmp_name'], $target)) {
        $stmt = $conn->prepare("INSERT INTO gallery (uploader, image, title, category, status, created_at) VALUES (?, ?, ?, ?, 'approved', NOW())");
        $uploader = 'admin';
        $stmt->bind_param("ssss", $uploader, $filename, $title, $category);
        $stmt->execute();
        $msg = "Image uploaded successfully!";
    } else {
        $msg = "Failed to upload image.";
    }
}

// Fetch uploaded images for preview
$images = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Upload Gallery</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
<style>
body {
    font-family:'Poppins', sans-serif;
    margin:0;
    background:#f5f7fb;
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

/* Main Content */
.main-content {
    margin-left: 240px;   /* sidebar ke liye space */
    padding:40px;
    min-height:100vh;
}

.upload-form {
    max-width:600px;
    margin: 0 auto 30px;
    background:#fff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}
.upload-form input, .upload-form select {
    width:100%;
    padding:10px;
    margin-bottom:15px;
    border-radius:8px;
    border:1px solid #ccc;
}
.upload-form button {
    padding:10px 20px;
    background:#4caf50;
    color:#fff;
    border:none;
    border-radius:25px;
    font-weight:600;
    cursor:pointer;
}
.upload-form button:hover { background:#45a049; }
.msg { color:green; margin-bottom:15px; text-align:center; }

/* Gallery Grid */
.gallery-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-top:30px;
}
.gallery-item {
    position:relative;
    overflow:hidden;
    border-radius:15px;
    cursor:pointer;
    background:#fff;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}
.gallery-item img {
    width:100%;
    height:200px;
    object-fit:cover;
    transition:0.4s ease;
    display:block;
}
.gallery-item:hover img { transform:scale(1.1); }
.gallery-overlay {
    position:absolute;
    bottom:0;
    left:0;
    right:0;
    background:rgba(0,0,0,0.6);
    color:#fff;
    padding:10px;
    text-align:center;
    transform: translateY(100%);
    transition:0.3s;
}
.gallery-item:hover .gallery-overlay { transform: translateY(0); }
.gallery-overlay h4 { margin:0; font-size:1.1rem; }
.gallery-overlay p { margin:2px 0 0; font-size:0.9rem; color:#aaffaa; }

</style>
</head>
<body>

  <?php include "sidebar.php"; ?>
<!-- Main Content -->
<div class="main-content">
  <div class="upload-form">
    <h2>Upload Gallery Image</h2>
    <?php if($msg) echo '<p class="msg">'.$msg.'</p>'; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="title" placeholder="Image Title" required>
        <input type="text" name="category" placeholder="Category (e.g., Street Food, Desserts)" required>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit" name="submit">Upload</button>
    </form>
  </div>

  <h2 class="section-title">Uploaded Images</h2>
  <div class="gallery-grid">
    <?php while($img = $images->fetch_assoc()): ?>
      <div class="gallery-item">
        <!-- Use relative web path, NOT local Windows path -->
        <img src="images/gallery/<?= htmlspecialchars($img['image']) ?>" alt="<?= htmlspecialchars($img['title']) ?>">
        <div class="gallery-overlay">
          <h4><?= htmlspecialchars($img['title']) ?></h4>
          <p><?= htmlspecialchars($img['category']) ?></p>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>

</body>
</html>
