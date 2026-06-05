<?php
include "db.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$results = [];

if($q !== ''){
    $stmt = $conn->prepare("SELECT id, name, image FROM dishes WHERE name LIKE CONCAT('%', ?, '%') AND availability='1' LIMIT 10");
    $stmt->bind_param("s", $q);
    $stmt->execute();
    $res = $stmt->get_result();
    while($row = $res->fetch_assoc()){
        $results[] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'image' => 'images/'.$row['image']
        ];
    }
    $stmt->close();
}
header('Content-Type: application/json');
echo json_encode($results);
?>
