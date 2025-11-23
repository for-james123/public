<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Carrito - BoquitaCome</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>
<body class="container py-4">
  <h1>Tu Carrito</h1>

  <?php if (empty($_SESSION['carrito'])): ?>
    <div class="alert alert-info">Tu carrito está vacío.</div>
  <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th>Plato</th>
          <th>Precio</th>
          <th>Cantidad</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php $total = 0; foreach ($_SESSION['carrito'] as $item): ?>
          <?php $subtotal = $item['precio'] * $item['cantidad']; $total += $subtotal; ?>
          <tr>
            <td><?= htmlspecialchars($item['nombre']) ?></td>
            <td>S/. <?= number_format($item['precio'], 2) ?></td>
            <td><?= $item['cantidad'] ?></td>
            <td>S/. <?= number_format($subtotal, 2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3">Total:</th>
          <th>S/. <?= number_format($total, 2) ?></th>
        </tr>
      </tfoot>
    </table>
    <button class="btn btn-success" onclick="confirmarPedido()">Confirmar pedido</button>
    <a href="carrito.php?accion=limpiar" class="btn btn-danger">Limpiar carrito</a>
  <?php endif; ?>

  <script>
    function confirmarPedido() {
      if (confirm("¿Estás seguro de confirmar el pedido?")) {
        $.post("procesar_pedido.php", function(respuesta) {
          alert(respuesta);
          window.location.href = "index.php";
        });
      }
    }
  </script>
</body>
</html>
