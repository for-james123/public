<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $hashed_password);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            $_SESSION['usuario'] = ['id' => $id];
            header("Location: direccion.php");
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - BoquitaCome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-container {
            height: 100vh;
        }

        .slider {
            background-size: cover;
            background-position: center;
            height: 100%;
            animation: sliderAnimation 15s infinite;
        }

        @keyframes sliderAnimation {
            0%   { background-image: url('assets/img/login1.jpg'); }
            33%  { background-image: url('assets/img/login2.jpg'); }
            66%  { background-image: url('assets/img/login3.jpg'); }
            100% { background-image: url('assets/img/login1.jpg'); }
        }

        .form-section {
            background: #cabbbbee;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-card {
            width: 100%;
            max-width: 400px;
            border-radius: 15px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            padding: 30px;
        }

        .form-card h3 {
            font-weight: 700;
            margin-bottom: 25px;
            color: #d32f2f;
        }

        .btn-rojo {
            background-color: #d32f2f;
            color: white;
        }

        .btn-rojo:hover {
            background-color: #b71c1c;
        }
    </style>
</head>
<body>

<div class="container-fluid login-container">
    <div class="row h-100">
        
        <div class="col-md-6 d-none d-md-block p-0">
            <div class="slider"></div>
        </div>

        
        <div class="col-md-6 form-section">
            <div class="form-card">
                <h3 class="text-center">Iniciar Sesión</h3>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger text-center"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-rojo w-100" type="submit">Ingresar</button>
                    <div class="text-center mt-3">
                        <a href="register.php">¿No tienes cuenta? Regístrate</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
