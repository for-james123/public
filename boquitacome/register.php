<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Error al registrar";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - BoquitaCome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .register-container {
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
            max-width: 450px;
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

<div class="container-fluid register-container">
    <div class="row h-100">
        <!-- Slider a la izquierda -->
        <div class="col-md-6 d-none d-md-block p-0">
            <div class="slider"></div>
        </div>

        <!-- Registro a la derecha -->
        <div class="col-md-6 form-section">
            <div class="form-card">
                <h3 class="text-center">Crear Cuenta</h3>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger text-center"><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button class="btn btn-rojo w-100" type="submit">Registrarse</button>
                    <div class="text-center mt-3">
                        <a href="login.php">¿Ya tienes una cuenta? Inicia sesión</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
