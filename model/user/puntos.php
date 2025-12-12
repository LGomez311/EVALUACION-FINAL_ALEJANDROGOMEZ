<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 2) {
    header('Location: ../../login.php');
    exit();
}
require_once('../../db/conection.php');
$db = new Database(); $con = $db->conectar();
$stmt = $con->prepare('SELECT documento, usuario, saldo, puntos FROM usuarios WHERE usuario = ?');
$stmt->execute([$_SESSION['usuario']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$recargas = $con->prepare('SELECT * FROM recargas WHERE usuario_id = ? ORDER BY fecha DESC');
$recargas->execute([$user['documento']]);
$rows = $recargas->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Mis Puntos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../css/estilos.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <a href="index.php" class="btn btn-link">&larr; Volver</a>
  <div class="card shadow">
    <div class="card-body">
      <h4>Mi Cuenta</h4>
      <p><strong>Usuario:</strong> <?=htmlspecialchars($user['usuario'])?></p>
      <p><strong>Documento:</strong> <?=htmlspecialchars($user['documento'])?></p>
      <p><strong>Saldo:</strong> $<?=number_format($user['saldo'],2)?></p>
      <p><strong>Puntos:</strong> <?=intval($user['puntos'])?></p>

      <h5 class="mt-4">Historial de recargas</h5>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead><tr><th>Fecha</th><th>Tipo</th><th>Modalidad</th><th>Valor</th><th>Puntos</th></tr></thead>
          <tbody>
            <?php foreach($rows as $r): ?>
              <tr>
                <td><?=htmlspecialchars($r['fecha'])?></td>
                <td><?=htmlspecialchars($r['tipo'])?></td>
                <td><?=htmlspecialchars($r['modalidad'])?></td>
                <td><?=number_format($r['valor'],2)?></td>
                <td><?=intval($r['puntos'])?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
</body>
</html>
