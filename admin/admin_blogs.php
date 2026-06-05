<?php
session_start();
include "../db.php";
include "../auth.php";

// Fetch categories
$categories = $conn->query("SELECT * FROM blog_categories ORDER BY name ASC");

// Fetch blogs with category and author info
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- TinyMCE -->
<script src="https://cdn.tiny.cloud/1/afyay0wnqpv0swy5nzvqgfusrnudxsbme5ex9gcvupyl66q8/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
tinymce.init({
    selector: '.editor',
    height: 300,
    menubar: false,
    plugins: 'lists link image code',
    toolbar: 'undo redo | bold italic underline | bullist numlist | link image | code'
});
</script>

<style>
body { font-family:'Segoe UI', sans-serif; background:#f8f9fa; padding:20px; }
.card { background:#fff; border-radius:12px; padding:20px; margin-bottom:25px; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
img.preview { max-width:120px; border-radius:8px; margin-top:8px; }
.blog-actions button { margin-left:5px; }
h2 { color:#27ae60; margin-bottom:20px; }
</style>
</head>
<body>

<div class="container">
  <a href="../admin_dashboard.php" class="btn btn-secondary mb-3">
    <i class="fa fa-arrow-left"></i> Back
</a>
<h2>Manage Blogs</h2>



<!-- Add New Blog -->
<div class="card">
    <h4>Add New Blog</h4>
    <form action="../api/blog_create.php" method="POST" enctype="multipart/form-data" onsubmit="tinymce.get('content').save()">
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
              <tr data-category-id="<?= $b['category_id'] ?>" data-content="<?= htmlspecialchars($b['content'], ENT_QUOTES) ?>">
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
                  <button class="btn btn-primary btn-sm btn-edit"
                          data-id="<?= $b['id'] ?>"
                          data-title="<?= htmlspecialchars($b['title'], ENT_QUOTES) ?>"
                          data-category="<?= $b['category_id'] ?>"
                          data-status="<?= $b['status'] ?>"
                          data-content="<?= htmlspecialchars($b['content'], ENT_QUOTES) ?>">
                    <i class="fa fa-edit"></i> Edit
                  </button>
                  <button class="btn btn-danger btn-sm btn-delete" data-id="<?= $b['id'] ?>"><i class="fa fa-trash"></i> Delete</button>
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

<!-- Edit Modal -->
<div class="modal fade" id="editBlogModal" tabindex="-1">
  <div class="modal-dialog">
    <form id="editBlogForm" enctype="multipart/form-data" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Blog</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="edit_id">
        <div class="mb-2">
          <label>Title</label>
          <input type="text" name="title" id="edit_title" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Category</label>
          <select name="category_id" id="edit_category" class="form-select" required>
            <?php
            $categories = $conn->query("SELECT * FROM blog_categories");
            while($c=$categories->fetch_assoc()){
              echo "<option value='{$c['id']}'>{$c['name']}</option>";
            }
            ?>
          </select>
        </div>
        <div class="mb-2">
          <label>Content</label>
          <textarea name="content" id="edit_content" class="editor"></textarea>
        </div>
        <div class="mb-2">
          <label>Status</label>
          <select name="status" id="edit_status" class="form-select" required>
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="archived">Archived</option>
          </select>
        </div>
        <div class="mb-2">
          <label>Image (Optional)</label>
          <input type="file" name="featured_image" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Update Blog</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>

<script>
$(document).ready(function(){

    // DELETE BLOG
    $(document).on('click','.btn-delete',function(){
        let id = $(this).data('id');
        let row = $(this).closest('tr');
        if(!confirm('Are you sure you want to delete this blog?')) return;

        $.post('../api/blog_delete.php',{id:id},function(resp){
            if(resp.status==='success'){
                row.fadeOut();
            }else{
                alert(resp.msg);
            }
        },'json');
    });

    // EDIT BLOG
    $(document).on('click','.btn-edit',function(){
        let btn = $(this);
        $('#edit_id').val(btn.data('id'));
        $('#edit_title').val(btn.data('title'));
        $('#edit_category').val(btn.data('category'));
        $('#edit_status').val(btn.data('status'));
        tinymce.get('edit_content').setContent(btn.data('content') || '');
        new bootstrap.Modal(document.getElementById('editBlogModal')).show();
    });

    // SUBMIT EDIT FORM
    $('#editBlogForm').on('submit', function(e){
        e.preventDefault();
        tinymce.get('edit_content').save();
        let formData = new FormData(this);

        $.ajax({
            url:'../api/blog_edit.php',
            type:'POST',
            data: formData,
            processData:false,
            contentType:false,
            dataType:'json',
            success:function(resp){
                if(resp.status==='success'){
                    alert('Blog updated successfully');
                    location.reload();
                }else{
                    alert(resp.msg);
                }
            }
        });
    });

});
</script>

</body>
</html>
