<?php
session_start();
session_destroy();
header("Location: login.php");
exit();
?>

// 6. includes/header.php (actualizado para mostrar login si no hay sesión)
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">BoquitaCome</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
      <li class="nav-item"><a class="nav-link" href="restaurantes.php">Restaurantes</a></li>
      <li class="nav-item"><a class="nav-link" href="recompensas.php">Recompensas</a></li>
      <li class="nav-item"><a class="nav-link" href="direccion.php">Dirección</a></li>
      <?php if (isset($_SESSION['usuario_id'])): ?>
        <li class="nav-item"><a class="nav-link" href="logout.php">Salir</a></li>
      <?php else: ?>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
