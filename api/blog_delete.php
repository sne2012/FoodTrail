<?php
session_start();
include "../db.php";
include "../auth.php"; // Ensure only admin can delete

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if(!$id){
    echo json_encode(['status'=>'error','msg'=>'Invalid blog ID']);
    exit;
}

// Get featured image to delete
$stmt = $conn->prepare("SELECT featured_image FROM blogs WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$featured_image = $res['featured_image'] ?? '';

// Delete blog
$stmt = $conn->prepare("DELETE FROM blogs WHERE id=?");
$stmt->bind_param("i",$id);

if($stmt->execute()){
    // Delete image file if exists
    if($featured_image && file_exists('../images/'.$featured_image)){
        unlink('../images/'.$featured_image);
    }
    echo json_encode(['status'=>'success']);
}else{
    echo json_encode(['status'=>'error','msg'=>$stmt->error]);
}
