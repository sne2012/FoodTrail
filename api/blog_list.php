<?php
include "../db.php";

$blogs=[];
$res=$conn->query("SELECT b.*, c.name as category_name, a.username as author_name FROM blogs b LEFT JOIN blog_categories c ON b.category_id=c.id LEFT JOIN admins a ON b.author_id=a.id ORDER BY b.created_at DESC");
while($row=$res->fetch_assoc()) $blogs[]=$row;

echo json_encode(['status'=>'success','blogs'=>$blogs]);
