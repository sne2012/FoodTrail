<?php
session_start();
include "db.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $result = $conn->query("SELECT * FROM vendors WHERE id = $id");
    $vendor = $result->fetch_assoc();
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("UPDATE vendors SET name=?, email=?, phone=?, address=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $email, $phone, $address, $id);
    $stmt->execute();

    header("Location: manage_vendors.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Vendor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

<div class="container">
  <h2>Edit Vendor</h2>
  <form method="POST">
    <input type="hidden" name="id" value="<?php echo $vendor['id']; ?>">

    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control" 
             value="<?php echo htmlspecialchars($vendor['name']); ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" 
             value="<?php echo htmlspecialchars($vendor['email']); ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control" 
             value="<?php echo htmlspecialchars($vendor['phone']); ?>" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Address</label>
      <input type="text" name="address" class="form-control" 
             value="<?php echo htmlspecialchars($vendor['address']); ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Update</button>
    <a href="manage_vendors.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

</body>
</html>
