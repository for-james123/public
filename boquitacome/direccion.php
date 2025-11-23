<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario']['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $direccion = $_POST['direccion'];

    $stmt = $conn->prepare("INSERT INTO direcciones (usuario_id, direccion) VALUES (?, ?)");
    $stmt->bind_param("is", $usuario_id, $direccion);
    $stmt->execute();

    header("Location: restaurantes.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BoquitaCome - Dirección</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('assets/img/slider1.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
        }

        .overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: -1;
        }

        .form-box {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            margin: 8% auto;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        .form-title {
            color: #d1001c;
            font-weight: bold;
        }

        .btn-boquita {
            background-color: #d1001c;
            color: white;
            font-weight: bold;
        }

        .btn-boquita:hover {
            background-color: #a00015;
        }
    </style>
</head>
<body>
<div class="overlay"></div>

<div class="form-box">
    <h2 class="text-center form-title mb-4">Por favor, ingresa tu dirección para continuar</h2>
    <form method="POST">
        <div class="mb-3">
            <input type="text" name="direccion" class="form-control" placeholder="Ej: Av. Siempre Viva 123" required>
        </div>
        <button type="submit" class="btn btn-boquita w-100">Guardar Dirección</button>
    </form>
</div>

</body>
</html>
