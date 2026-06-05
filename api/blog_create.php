<?php
session_start();
include "../db.php";
include "../auth.php";

header('Content-Type: application/json');

$response = ['status'=>'error','msg'=>'Something went wrong'];

if($_SERVER['REQUEST_METHOD']==='POST'){

    $title = trim($_POST['title'] ?? '');
    $category_id = intval($_POST['category_id'] ?? 0);
    $content = trim($_POST['content'] ?? '');
    $status = $_POST['status'] ?? '';
    $author_id = $_SESSION['admin_id'] ?? 0;

    if(!$title || !$content || !$status || !$author_id){
        echo json_encode(['status'=>'error','msg'=>'Missing required fields']);
        exit;
    }

    // --- Generate slug ---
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

    // --- Handle image ---
    $featured_image = null;
    if(isset($_FILES['featured_image']) && $_FILES['featured_image']['error']==0){
        $ext = pathinfo($_FILES['featured_image']['name'], PATHINFO_EXTENSION);
        $filename = 'blog_'.time().'_'.rand(1000,9999).'.'.$ext;
        $target = '../images/'.$filename;
        if(move_uploaded_file($_FILES['featured_image']['tmp_name'],$target)){
            $featured_image = $filename;
        }
    }

    // --- Insert into DB ---
    $stmt = $conn->prepare("INSERT INTO blogs (title, slug, category_id, content, featured_image, author_id, status, created_at) VALUES (?,?,?,?,?,?,?,NOW())");
    $stmt->bind_param("ssissis", $title, $slug, $category_id, $content, $featured_image, $author_id, $status);

    if($stmt->execute()){
        $response = ['status'=>'success','msg'=>'Blog created successfully', 'blog_id'=>$stmt->insert_id];
    } else {
        $response['msg'] = $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

echo json_encode($response);
