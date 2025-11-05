<?php
require_once __DIR__ . '/../config/database.php';

$username = 'testuser';
$password = 'Test1234';
$email = 'testuser@example.com';

$hashed = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
if($stmt = mysqli_prepare($conn, $sql)){
    mysqli_stmt_bind_param($stmt, 'sss', $username, $hashed, $email);
    if(mysqli_stmt_execute($stmt)){
        echo "inserted\n";
    } else {
        echo "insert error: " . mysqli_error($conn) . "\n";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "prepare error: " . mysqli_error($conn) . "\n";
}
?>