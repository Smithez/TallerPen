<?php
require_once __DIR__ . '/../config/database.php';

// Debug: mostrar errores en desarrollo local
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $email = trim($_POST["email"]);
    
    // Validar email
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $register_err = "Formato de email inválido.";
    }
    
    // Verificar si el usuario ya existe
    $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
    if($stmt = mysqli_prepare($conn, $sql)){
        mysqli_stmt_bind_param($stmt, "ss", $username, $email);
        if(mysqli_stmt_execute($stmt)){
            mysqli_stmt_store_result($stmt);
            if(mysqli_stmt_num_rows($stmt) > 0){
                $register_err = "Este usuario o email ya está registrado.";
            }
        }
        mysqli_stmt_close($stmt);
    }
    
    if(empty($register_err)){
        $sql = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
        if($stmt = mysqli_prepare($conn, $sql)){
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            mysqli_stmt_bind_param($stmt, "sss", $username, $hashed_password, $email);
            if(mysqli_stmt_execute($stmt)){
                header("location: login.php");
                exit();
            } else {
                echo "Error! Por favor intente más tarde. Detalle: " . mysqli_error($conn);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="text-center">Registro</h2>
                    </div>
                    <div class="card-body">
                        <?php 
                        if(!empty($register_err)){
                            echo '<div class="alert alert-danger">' . $register_err . '</div>';
                        }        
                        ?>
                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                            <div class="mb-3">
                                <label for="username" class="form-label">Usuario</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>    
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <input type="submit" class="btn btn-primary w-100" value="Registrarse">
                            </div>
                            <p class="text-center">¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>