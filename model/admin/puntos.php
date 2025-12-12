<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 1) {
    header('Location: ../../login.php');
    exit();
}

require_once('../../db/conection.php');
$db = new Database();
$con = $db->conectar();

$usuarios = $con->query('SELECT documento, usuario, saldo, puntos FROM usuarios ORDER BY puntos DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Puntos Usuarios</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../css/estilos.css" rel="stylesheet">

</head>
<body>

<div class="container py-4">

  <a href="index.php" class="btn btn-primary shadow-sm rounded-pill px-4 py-2 mb-3">
    ← Volver
  </a>

  <div class="panel-card shadow-sm p-4">

    <h3 class="fw-bold text-primary mb-3">Puntos y Balances</h3>

    <div class="table-responsive">
      <table class="table table-hover align-middle modern-table">
        <thead>
          <tr>
            <th>Usuario</th>
            <th>Documento</th>
            <th>Saldo (COP)</th>
            <th>Puntos</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach($usuarios as $u): ?>
            <tr>
              <td><?= htmlspecialchars($u['usuario']) ?></td>
              <td><?= htmlspecialchars($u['documento']) ?></td>
              <td>$<?= number_format($u['saldo'], 2) ?></td>
              <td class="fw-bold text-primary"><?= intval($u['puntos']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>

      </table>
    </div>

  </div>

</div>

</body>
</html>
