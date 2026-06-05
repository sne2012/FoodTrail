<?php
session_start();
include "../db.php";
include "../auth.php";

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$category_id = intval($_POST['category_id'] ?? 0);
$content = trim($_POST['content'] ?? '');
$status = $_POST['status'] ?? '';

if(!$id || !$title || !$category_id || !$content || !$status){
    echo json_encode(['status'=>'error','msg'=>'Missing required fields']);
    exit;
}

// Get old image
$stmt = $conn->prepare("SELECT featured_image FROM blogs WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$featured_image = $res['featured_image'];

// Handle new image
if(isset($_FILES['featured_image']) && $_FILES['featured_image']['error']==0){
    $ext = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
    $filename = 'blog_'.time().'.'.$ext;
    $target='../images/'.$filename;
    if(move_uploaded_file($_FILES['featured_image']['tmp_name'],$target)){
        if($featured_image && file_exists('../images/'.$featured_image)) unlink('../images/'.$featured_image);
        $featured_image = $filename;
    }
}

// Update blog
$stmt = $conn->prepare("UPDATE blogs SET title=?, category_id=?, content=?, featured_image=?, status=? WHERE id=?");
$stmt->bind_param("sisssi",$title,$category_id,$content,$featured_image,$status,$id);

if($stmt->execute()){
    echo json_encode(['status'=>'success']);
}else{
    echo json_encode(['status'=>'error','msg'=>$stmt->error]);
}
?>
