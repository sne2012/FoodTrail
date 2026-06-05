<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);

    if (empty($email)) {
        echo "empty";
        exit;
    }

    $stmt = $conn->prepare("SELECT id FROM customers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    echo $stmt->num_rows > 0 ? "found" : "notfound";

    $stmt->close();
    $conn->close();
}
?>
