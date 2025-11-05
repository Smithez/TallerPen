<?php
require_once __DIR__ . '/../config/database.php';

$result = mysqli_query($conn, "SELECT id, username, email, created_at FROM users");
if(!$result){
    echo "Query error: " . mysqli_error($conn);
    exit;
}

$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
header('Content-Type: application/json');
echo json_encode($rows, JSON_PRETTY_PRINT);
?>