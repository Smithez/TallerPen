<?php
require_once __DIR__ . '/../config/database.php';

$username = 'testuser';
$password = 'Test1234';

$sql = "SELECT password FROM users WHERE username = ?";
if($stmt = mysqli_prepare($conn, $sql)){
    mysqli_stmt_bind_param($stmt, 's', $username);
    if(mysqli_stmt_execute($stmt)){
        mysqli_stmt_store_result($stmt);
        if(mysqli_stmt_num_rows($stmt) == 1){
            mysqli_stmt_bind_result($stmt, $hashed);
            mysqli_stmt_fetch($stmt);
            if(password_verify($password, $hashed)){
                echo "password ok\n";
            } else {
                echo "password mismatch\n";
            }
        } else {
            echo "user not found\n";
        }
    } else {
        echo "execute error: " . mysqli_error($conn) . "\n";
    }
    mysqli_stmt_close($stmt);
} else {
    echo "prepare error: " . mysqli_error($conn) . "\n";
}
?>