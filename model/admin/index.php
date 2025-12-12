<?php

session_start();
if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 1) {
    header('Location: ../../login.php');
    exit();
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Panel Admin</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../css/estilos.css" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark panel-navbar">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#"> Gasolinera - Admin</a>

    <div class="d-flex align-items-center">
      <span class="navbar-text me-3 text-white fw-semibold">
        Hola, <?=htmlspecialchars($_SESSION['usuario'])?>
      </span>
      <a class="btn btn-light btn-sm rounded-pill px-3" href="../../controller/logout.php">
        Cerrar sesión
      </a>
    </div>
  </div>
</nav>


<div class="container py-4">

  <h2 class="fw-bold mb-4 text-primary">Panel de Gestión</h2>

  <div class="row gy-4">

    <div class="col-12 col-md-4">
      <div class="panel-card shadow-sm">
        <h5 class="fw-bold">Registrar Usuario</h5>
        <p>Crea nuevos usuarios con rol admin o user.</p>
        <a href="registrar.php" class="btn panel-btn w-100">Ir a Registrar</a>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="panel-card shadow-sm">
        <h5 class="fw-bold">Recargar</h5>
        <p>Realiza recargas por precio o por galón.</p>
        <a href="recarga.php" class="btn panel-btn w-100">Ir a Recarga</a>
      </div>
    </div>

    <div class="col-12 col-md-4">
      <div class="panel-card shadow-sm">
        <h5 class="fw-bold">Ver Puntos</h5>
        <p>Consulta puntos y balances de los usuarios.</p>
        <a href="puntos.php" class="btn panel-btn w-100">Ver Puntos</a>
      </div>
    </div>

  </div>
</div>

</body>
</html>
