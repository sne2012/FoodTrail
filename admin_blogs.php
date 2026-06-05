<?php
session_start();
include "../db.php";
include "../auth.php";

// Fetch categories
$categories = $conn->query("SELECT * FROM blog_categories ORDER BY name ASC");

// Fetch blogs
$sql = "SELECT b.*, c.name as category_name, a.username as author_name
        FROM blogs b
        LEFT JOIN blog_categories c ON b.category_id = c.id
        LEFT JOIN admins a ON b.author_id = a.id
        ORDER BY b.created_at DESC";
$blogs = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Blogs - TasteTrail</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<script src="https://cdn.tiny.cloud/1/afyay0wnqpv0swy5nzvqgfusrnudxsbme5ex9gcvupyl66q8/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
tinymce.init({
    selector: '.editor',
    height: 300,
    menubar: false,
    plugins: 'lists link image code',
    toolbar: 'undo redo | bold italic underline | bullist numlist | link image | code'
});

function submitForm(form){
    if(tinyMCE.get('content')){
        tinyMCE.get('content').save();
    }
    return true;
}

// Delete blog via AJAX
function deleteBlog(id, row){
    if(!confirm('Are you sure you want to delete this blog?')) return;
    $.post('../api/blog_delete.php', {id:id}, function(resp){
        let r = JSON.parse(resp);
        if(r.status==='success'){
            $(row).closest('tr').fadeOut();
        } else {
            alert(r.msg);
        }
    });
}

// Edit blog via AJAX (simple inline for demo)
function editBlog(id, row){
    let title = prompt("Enter new title:", $(row).closest('tr').find('td:eq(1)').text());
    if(title===null) return; // cancelled
    $.post('../api/blog_edit.php', {id:id, title:title}, function(resp){
        let r = JSON.parse(resp);
        if(r.status==='success'){
            $(row).closest('tr').find('td:eq(1)').text(title);
            alert('Blog updated successfully!');
        } else {
            alert(r.msg);
        }
    });
}
</script>

<style>
body { font-family:'Segoe UI', sans-serif; background:#f8f9fa; padding:20px; }
.card { background:#fff; border-radius:12px; padding:20px; margin-bottom:25px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
img.preview { max-width:120px; border-radius:8px; margin-top:8px; }
.blog-actions a { margin-left:5px; cursor:pointer; }
h2 { color:#27ae60; margin-bottom:20px; }
</style>
</head>
<body>
     <?php include "sidebar.php"; ?>

<div class="container">
<h2>Manage Blogs</h2>

<!-- Add New Blog -->
<div class="card">
    <h4>Add New Blog</h4>
    <form action="../api/blog_create.php" method="POST" enctype="multipart/form-data" onsubmit="return submitForm(this)">
      <div class="mb-3">
        <input type="text" name="title" class="form-control" placeholder="Blog Title" required>
      </div>
      <div class="mb-3">
        <select name="category_id" class="form-select" required>
          <option value="">Select Category</option>
          <?php while($c=$categories->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-3">
        <textarea name="content" class="editor" id="content"></textarea>
      </div>
      <div class="mb-3">
        <input type="file" name="featured_image" accept="image/*" class="form-control">
      </div>
      <div class="mb-3">
        <select name="status" class="form-select" required>
          <option value="draft">Draft</option>
          <option value="published">Published</option>
          <option value="archived">Archived</option>
        </select>
      </div>
      <button type="submit" class="btn btn-success"><i class="fa fa-plus"></i> Add Blog</button>
    </form>
</div>

<!-- All Blogs -->
<div class="card mt-4">
    <h4>All Blogs</h4>
    <?php if($blogs->num_rows>0): ?>
      <div class="table-responsive">
        <table class="table table-bordered align-middle">
          <thead class="table-light">
            <tr>
              <th>ID</th>
              <th>Title</th>
              <th>Category</th>
              <th>Status</th>
              <th>Author</th>
              <th>Created At</th>
              <th>Image</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($b=$blogs->fetch_assoc()): ?>
              <tr>
                <td><?= $b['id'] ?></td>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['category_name']) ?></td>
                <td><?= htmlspecialchars($b['status']) ?></td>
                <td><?= htmlspecialchars($b['author_name']) ?></td>
                <td><?= date("d M Y", strtotime($b['created_at'])) ?></td>
                <td>
                  <?php if($b['featured_image'] && file_exists('../images/'.$b['featured_image'])): ?>
                    <img src="../images/<?= $b['featured_image'] ?>" class="preview">
                  <?php else: ?>
                    -
                  <?php endif; ?>
                </td>
                <td class="blog-actions">
                  <a onclick="editBlog(<?= $b['id'] ?>, this)" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Edit</a>
                  <a onclick="deleteBlog(<?= $b['id'] ?>, this)" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Delete</a>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p>No blogs found.</p>
    <?php endif; ?>
</div>

</div>
</body>
</html>
