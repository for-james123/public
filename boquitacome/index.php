
<?php include 'includes/navbar.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>BoquitaCome - Inicio</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .carousel-item {
            height: 100vh;
            min-height: 500px;
            background-size: cover;
            background-position: center;
        }

        .carousel-caption {
            bottom: 50%;
            transform: translateY(50%);
        }

        .carousel-caption h1 {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }

        .overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4); /* oscurece un poco las imágenes */
        }
        
    </style>
</head>
<body>

<div id="slider" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active" style="background-image: url('assets/img/slider1.jpg');">
            <div class="overlay"></div>
            <div class="carousel-caption text-white">
                <h1>Bienvenidos a <span class="text-warning">BoquitaCome</span></h1>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item" style="background-image: url('assets/img/slider2.jpg');">
            <div class="overlay"></div>
            <div class="carousel-caption text-white">
                <h1>¡Pide tus platos favoritos en segundos!</h1>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="carousel-item" style="background-image: url('assets/img/slider3.jpg');">
            <div class="overlay"></div>
            <div class="carousel-caption text-white">
                <h1>Recompensas, promociones y más</h1>
            </div>
        </div>
    </div>

    <!-- Controles -->
    <button class="carousel-control-prev" type="button" data-bs-target="#slider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#slider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
