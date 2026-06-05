<?php
session_start();
include "../db.php";
include "../auth.php";

header('Content-Type: application/json');

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo json_encode(['status'=>'error','msg'=>'Invalid request']);
    exit;
}

$title = trim($_POST['title'] ?? '');
$category_id = intval($_POST['category_id'] ?? 0);
$content = $_POST['content'] ?? '';
$status = $_POST['status'] ?? '';
$author_id = $_SESSION['admin_id'] ?? 0;

if(!$title || !$content || !$status || !$author_id){
    echo json_encode(['status'=>'error','msg'=>'Missing required fields']);
    exit;
}

// Generate slug
function slugify($text){
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return $text ?: 'blog-'.time();
}
$slug = slugify($title);

// Handle image
$image_name = '';
if(isset($_FILES['featured_image']) && $_FILES['featured_image']['error']==0){
    $ext = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
    $image_name = time().'_'.rand(1000,9999).'.'.$ext;
    move_uploaded_file($_FILES['featured_image']['tmp_name'], "../images/".$image_name);
}

// Insert into DB
$stmt = $conn->prepare("INSERT INTO blogs (title, slug, category_id, content, status, author_id, featured_image, created_at) VALUES (?,?,?,?,?,?,?,NOW())");
$stmt->bind_param("ssissis", $title, $slug, $category_id, $content, $status, $author_id, $image_name);

if($stmt->execute()){
    echo json_encode(['status'=>'success', 'blog_id'=>$stmt->insert_id]);
} else {
    echo json_encode(['status'=>'error','msg'=>'Database error: '.$stmt->error]);
}

$stmt->close();
$conn->close();
