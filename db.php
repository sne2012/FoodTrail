<?php
$conn = new mysqli('localhost', 'root', '', 'localfoodfinder');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
