<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

$sql = "SELECT * FROM courses";
$result = mysqli_query($conn, $sql);

$courses = array();
while($row = mysqli_fetch_assoc($result)) {
    $courses[] = $row;
}

echo json_encode($courses);
?>