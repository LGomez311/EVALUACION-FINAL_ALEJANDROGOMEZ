<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 2) {
    header('Location: ../../login.php');
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Panel Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../css/estilos.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Cuenta Usuario</a>
    <div class="d-flex">
      <span class="me-3">Hola, <?=htmlspecialchars($_SESSION['usuario'])?></span>
      <a class="btn btn-outline-secondary" href="../../controller/logout.php">Salir</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="card shadow col-md-6 mx-auto">
    <div class="card-body text-center">
      <h4>Mis puntos</h4>
      <?php
        require_once('../../db/conection.php');
        $db = new Database(); $con = $db->conectar();
        $stmt = $con->prepare('SELECT puntos, saldo FROM usuarios WHERE usuario = ?');
        $stmt->execute([$_SESSION['usuario']]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
      ?>
      <p class="display-6"><?=intval($data['puntos'])?></p>
      <p>Saldo: $<?=number_format($data['saldo'],2)?></p>
      <a href="puntos.php" class="btn btn-primary">Ver detalle</a>
    </div>
  </div>
</div>
</body>
</html>
