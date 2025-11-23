<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['usuario']['id'];
$stmt = $conn->prepare("SELECT nombre, puntos FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$stmt->bind_result($nombre, $puntos);
$stmt->fetch();
$stmt->close();

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['recompensa_id'])) {
    $recompensa_id = $_POST['recompensa_id'];

    $stmt = $conn->prepare("SELECT nombre, puntos_requeridos FROM recompensas WHERE id = ?");
    $stmt->bind_param("i", $recompensa_id);
    $stmt->execute();
    $stmt->bind_result($nombre_recompensa, $puntos_requeridos);
    $stmt->fetch();
    $stmt->close();

    if ($puntos >= $puntos_requeridos) {
        $stmt = $conn->prepare("UPDATE usuarios SET puntos = puntos - ? WHERE id = ?");
        $stmt->bind_param("ii", $puntos_requeridos, $id_usuario);
        $stmt->execute();
        $stmt->close();

        $puntos -= $puntos_requeridos;
        $mensaje = "Canjeaste '$nombre_recompensa' por $puntos_requeridos puntos.";
    } else {
        $mensaje = "No tienes suficientes puntos para canjear '$nombre_recompensa'.";
    }
}

$recompensas = [];
$result = $conn->query("SELECT * FROM recompensas");
while ($row = $result->fetch_assoc()) {
    $recompensas[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recompensas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .recompensa-img {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        .card {
            height: 100%;
        }
        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4">

  <div class="container-fluid">
    <a class="navbar-brand" href="#">BoquitaCome</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="restaurantes.php">Restaurantes</a></li>
        <li class="nav-item"><a class="nav-link active" href="recompensas.php">Recompensas</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Cerrar Sesión</a></li>
      </ul>
      <span class="navbar-text text-light me-2">
        <?= htmlspecialchars($nombre) ?> | Puntos: <strong><?= $puntos ?></strong>
      </span>
    </div>
  </div>
</nav>

<div class="container">
    <h3 class="mb-3">Catálogo de Recompensas</h3>

    <?php if ($mensaje): ?>
        <div class="alert alert-info"><?= $mensaje ?></div>
    <?php endif; ?>

    <div class="row">
        <?php foreach ($recompensas as $r): ?>
            <div class="col-md-4 mb-4 d-flex">
                <div class="card w-100">
                    <?php
                    $nombre_lower = strtolower($r['nombre']);
                    $id = $r['id'];

                    if ($nombre_lower == 'gaseosa' && $id == 1) {
                        $img_url = 'https://cdn.pixabay.com/photo/2015/01/08/04/16/box-592366_1280.jpg';
                    } elseif ($nombre_lower == 'gaseosa' && $id == 8) {
                        $img_url = 'https://cdn.pixabay.com/photo/2020/05/10/05/14/pepsi-5152332_1280.jpg';
                    } elseif ($nombre_lower == 'gaseosa' && $id == 3) {
                        $img_url = 'https://plazavea.vteximg.com.br/arquivos/ids/30289131-512-512/gaseosa-inca-kola-paquete-12-botellas-600ml-cu.jpg';
                    } elseif (str_contains($nombre_lower, 'postre')) {
                        $img_url = 'https://cdn.pixabay.com/photo/2014/03/07/11/00/bananas-282313_1280.jpg';
                    } elseif (str_contains($nombre_lower, 'combo')) {
                        $img_url = 'https://cdn.pixabay.com/photo/2016/03/05/19/02/hamburger-1238246_640.jpg';
                    } elseif (str_contains($nombre_lower, 'pizza')) {
                        $img_url = 'https://cdn.pixabay.com/photo/2017/12/09/08/18/pizza-3007395_640.jpg';
                    } elseif (str_contains($nombre_lower, 'hamburguesa')) {
                        $img_url = 'https://cdn.pixabay.com/photo/2022/06/14/18/58/beef-burger-7262651_1280.jpg';
                    } else {
                        $img_url = 'https://cdn.pixabay.com/photo/2017/08/30/07/52/food-2690964_640.jpg';
                    }
                    ?>
                    <img src="<?= $img_url ?>" class="card-img-top recompensa-img" alt="<?= htmlspecialchars($r['nombre']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($r['nombre']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($r['descripcion']) ?></p>
                        <p><strong><?= $r['puntos_requeridos'] ?> puntos</strong></p>
                        <form method="POST">
                            <input type="hidden" name="recompensa_id" value="<?= $r['id'] ?>">
                            <button type="submit" class="btn btn-primary"
                                <?= ($puntos < $r['puntos_requeridos']) ? 'disabled' : '' ?>>
                                Canjear
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'includes/footer.php'; ?>
</body>
</html>
