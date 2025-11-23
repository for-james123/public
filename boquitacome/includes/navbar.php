<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="index.php">BoquitaCome</a>
    
    <!-- Botón para menú en pantallas pequeñas -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Enlaces -->
    <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Inicio</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="restaurantes.php">Restaurantes</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="recompensas.php">Recompensas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="direccion.php">Direcciones</a>
        </li>
      </ul>

      <!-- Teléfono en la esquina -->
      <span class="navbar-text text-white me-3 d-none d-lg-block">
        📞 (01) 123-4567
      </span>

      <!-- Botones de login/logout -->
      <ul class="navbar-nav">
        <?php
        session_start();
        if (isset($_SESSION['usuario_id'])) {
          echo '<li class="nav-item"><a class="nav-link" href="logout.php">Cerrar sesión</a></li>';
        } else {
          echo '<li class="nav-item"><a class="nav-link" href="login.php">Iniciar sesión</a></li>';
          echo '<li class="nav-item"><a class="nav-link" href="register.php">Registrarse</a></li>';
        }
        ?>
      </ul>
    </div>
  </div>
</nav>
