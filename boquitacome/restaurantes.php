<?php
session_start();
require_once 'includes/db.php';

// Inicializar carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Productos disponibles (simulados)
$productos = [
    1 => ["nombre" => "¡3x1 EN MEDIANAS!", "precio" => 22.90, "id" => 1],
    2 => ["nombre" => "COMBO FUTBOLERO", "precio" => 35.90, "id" => 2],
    3 => ["nombre" => "BOX GOLEADOR", "precio" => 38.90, "id" => 3],
    4 => ["nombre" => "BOX GRANDE", "precio" => 49.90, "id" => 4],
];

// Agregar producto
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['producto_id'])) {
    $id = $_POST['producto_id'];
    if (isset($productos[$id])) {
        $_SESSION['carrito'][] = $productos[$id];
    }
}

// Vaciar carrito
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['vaciar'])) {
    $_SESSION['carrito'] = [];
}

// Confirmar pedido
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['confirmar'])) {
    if (isset($_SESSION['usuario']['id']) && !empty($_SESSION['carrito'])) {
        $usuario_id = $_SESSION['usuario']['id'];
        $fecha = date('Y-m-d H:i:s');

        // Insertar pedido
        $stmt = $conn->prepare("INSERT INTO pedidos (usuario_id, fecha) VALUES (?, ?)");
        $stmt->bind_param("is", $usuario_id, $fecha);
        $stmt->execute();
        $pedido_id = $stmt->insert_id;
        $stmt->close();

        // Insertar detalles
        $stmt = $conn->prepare("INSERT INTO detalles_pedido (pedido_id, plato_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        foreach ($_SESSION['carrito'] as $producto) {
            $plato_id = $producto['id'];
            $cantidad = 1; // Asumimos 1 unidad por producto
            $precio = $producto['precio'];
            $stmt->bind_param("iiid", $pedido_id, $plato_id, $cantidad, $precio);
            $stmt->execute();
            
        }
        $stmt->close();

        // Vaciar carrito
        $_SESSION['carrito'] = [];

        // Mostrar mensaje JS
        echo "<script>alert('¡Compra procesada exitosamente!'); window.location='restaurantes.php';</script>";
        exit;
    } else {
        echo "<script>alert('Debes iniciar sesión y tener productos en el carrito.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Restaurantes - BoquitaCome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fff8f5; font-family: 'Segoe UI', sans-serif; }
    .navbar { background-color: #c8102e !important; }
    .navbar-brand, .nav-link { color: white !important; }
    .contenido-promos { display: flex; flex-wrap: wrap; padding: 2rem; gap: 2rem; justify-content: center; }
    .carrito, .productos { background: white; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); padding: 1.5rem; }
    .carrito { flex: 1 1 300px; }
    .productos { flex: 2 1 600px; display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
    .producto h3 { color: #c8102e; }
    .producto span { display: block; font-weight: bold; font-size: 18px; margin-top: 10px; }
    .producto form button { background-color: #c8102e; color: white; border: none; margin-top: 10px; padding: 10px 20px; border-radius: 10px; }
    .vaciar-btn, .confirmar-btn { margin-top: 10px; background-color: #888; color: white; border: none; padding: 8px 16px; border-radius: 8px; }
    .confirmar-btn { background-color: #28a745; }
  </style>
</head>
<body>

<!-- Menú principal -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php">🍽️ BoquitaCome</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="recompensas.php">Recompensas</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Pedidos</a></li>
        <?php if (isset($_SESSION['usuario'])): ?>
          <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar Sesión</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php">Ingresar</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Contenido principal -->
<div class="contenido-promos">

  <!-- Carrito -->
  <aside class="carrito">
    <h4>🛒 Tu carrito</h4>
    <?php if (!empty($_SESSION['carrito'])): ?>
      <ul class="list-group">
        <?php foreach ($_SESSION['carrito'] as $item): ?>
          <li class="list-group-item d-flex justify-content-between align-items-center">
            <?= htmlspecialchars($item['nombre']) ?>
            <span>S/. <?= number_format($item['precio'], 2) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="mt-3 fw-bold">Total: S/. 
        <?= number_format(array_sum(array_column($_SESSION['carrito'], 'precio')), 2) ?>
      </p>
      <!-- Vaciar y confirmar -->
      <form method="POST">
        <input type="hidden" name="vaciar" value="1">
        <button type="submit" class="vaciar-btn">Vaciar carrito</button>
      </form>
      <form method="POST">
        <input type="hidden" name="confirmar" value="1">
        <button type="submit" class="confirmar-btn">Confirmar Pedido</button>
      </form>
    <?php else: ?>
      <p>Tu canasta está vacía.</p>
    <?php endif; ?>
  </aside>

  <!-- Productos -->
<section class="productos">
  <?php foreach ($productos as $id => $producto): ?>
    <div class="producto">
      <?php
        $imagenes = [
          1 => "https://images.ctfassets.net/gxc4u4llwrnk/7MMoUHTpV0iicRftLGQ6LS/9768a58ad761e95118ff00440ec8c338/ChinaWok_M.png?w=480&h=242&q=100&fm=png&bg=transparent",
          2 => "https://cdn.sanity.io/images/czqk28jt/prod_plk_us/4a944f67574ee70589c21f06c9de036d8e4605cb-1800x900.png?w=1158&q=70&fit=max&auto=format",
          3 => "https://peruretail.sfo3.cdn.digitaloceanspaces.com/wp-content/uploads/Burger-King.png",
          4 => "https://media-cdn.tripadvisor.com/media/photo-m/1280/20/9f/25/59/great-food.jpg"
        ];
        $imgSrc = $imagenes[$id] ?? 'https://via.placeholder.com/250';
      ?>
      <img src="<?= $imgSrc ?>" alt="<?= $producto["nombre"] ?>" style="width:100%; border-radius:10px; object-fit:cover; max-height:180px;">
      <h3><?= $producto["nombre"] ?></h3>
      <p>¡Delicioso y al mejor precio!</p>
      <span>S/. <?= number_format($producto["precio"], 2) ?></span>
      <form method="POST">
        <input type="hidden" name="producto_id" value="<?= $id ?>">
        <button type="submit">Seleccionar</button>
      </form>
    </div>
  <?php endforeach; ?>
</section>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'includes/footer.php'; ?>
</body>
</html>
