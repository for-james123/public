<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['usuario_id'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Acceso restringido.</div></div>";
    exit();
}

// Crear restaurante waaaaaaaa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $imagen = $_POST['imagen'];

    $stmt = $conn->prepare("INSERT INTO restaurantes (nombre, descripcion, imagen) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $descripcion, $imagen);
    $stmt->execute();
}

// todos los restaurantes 
$resultado = $conn->query("SELECT * FROM restaurantes");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gestionar Restaurantes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .navbar-custom {
            background-color: #c8102e;
        }
        .btn-primary {
            background-color: #c8102e;
            border-color: #c8102e;
        }
        .btn-primary:hover {
            background-color: #a00e25;
        }
        h2 {
            color: #c8102e;
        }
        .table img {
            border-radius: 10px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
  <div class="container-fluid">
    <a class="navbar-brand" href="../index.php">BoquitaCome</a>
  </div>
</nav>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Gestionar Restaurantes</h2>

    <form method="POST" class="mb-4 bg-white p-4 rounded shadow-sm">
        <div class="mb-2">
            <input type="text" name="nombre" class="form-control" placeholder="Nombre del restaurante" required>
        </div>
        <div class="mb-2">
            <textarea name="descripcion" class="form-control" placeholder="Descripción" required></textarea>
        </div>
        <div class="mb-2">
            <input type="text" name="imagen" class="form-control" placeholder="Nombre del archivo de imagen (ej: pizza.jpg)" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Agregar Restaurante</button>
    </form>

    <table class="table table-bordered table-striped bg-white">
        <thead class="table-danger">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Imagen</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['nombre']; ?></td>
                <td><?php echo $row['descripcion']; ?></td>
                <td><img src="../assets/img/<?php echo $row['imagen']; ?>" width="100"></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>