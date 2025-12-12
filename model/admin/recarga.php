<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 1) {
    header('Location: ../../login.php');
    exit();
}

require_once('../../db/conection.php');
$db = new Database(); 
$con = $db->conectar();

$msg = '';
$usuarios = $con->query('SELECT documento, usuario FROM usuarios WHERE rol_id = 2 ORDER BY usuario')->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recargar'])) {

    $user_id = intval($_POST['user_id']);
    $tipo = ($_POST['tipo_fuel'] === 'acpm') ? 'acpm' : 'gasolina';
    $modo = ($_POST['modo'] === 'galon') ? 'galon' : 'precio';
    $monto = floatval($_POST['monto']);
    $galones = floatval($_POST['galones']);

    // Calcular puntos
    if ($modo === 'precio') {
        $puntos = $monto > 0 ? floor($monto / 15000) : 0;
        $valor = $monto;
    } else {
        $puntos = $galones > 0 ? floor($galones) : 0;
        $valor = $monto;
    }

    try {
        $con->beginTransaction();

        $upd = $con->prepare('UPDATE usuarios SET saldo = saldo + ?, puntos = puntos + ? WHERE documento = ?');
        $upd->execute([$valor, $puntos, $user_id]);

        $ins = $con->prepare('INSERT INTO recargas (usuario_id, tipo, modalidad, valor, puntos) VALUES (?,?,?,?,?)');
        $ins->execute([$user_id, $tipo, $modo, $valor, $puntos]);

        $con->commit();
        $msg = "Recarga procesada. Puntos agregados: $puntos";
    } catch (Exception $e) {
        $con->rollBack();
        $msg = 'Error procesando la recarga.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Recargar</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../css/panel-estilo.css" rel="stylesheet">

</head>
<body>

<div class="container py-4">

  <a href="index.php" class="btn btn-primary btn-login">
    ← Volver
  </a>

  <div class="panel-card shadow-sm p-4">

    <h3 class="fw-bold text-primary mb-3">Recargar Usuario</h3>

    <?php if($msg): ?>
      <div class="alert alert-info rounded-pill px-4"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form method="post" class="row g-3">

      <div class="col-md-6">
        <label class="form-label fw-semibold">Usuario</label>
        <select name="user_id" class="form-select rounded-pill" required>
          <option value="">-- Seleccione --</option>
          <?php foreach($usuarios as $u): ?>
            <option value="<?= $u['documento'] ?>">
              <?= htmlspecialchars($u['usuario'] .' ('. $u['documento'] .')') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-6 col-md-3">
        <label class="form-label fw-semibold">Tipo</label>
        <select name="tipo_fuel" class="form-select rounded-pill">
          <option value="gasolina">Gasolina</option>
          <option value="acpm">ACPM (Diesel)</option>
        </select>
      </div>

      <div class="col-6 col-md-3">
        <label class="form-label fw-semibold">Modo</label>
        <select name="modo" class="form-select rounded-pill" onchange="toggleFields(this.value)" required>
          <option value="precio">Por precio</option>
          <option value="galon">Por galón</option>
        </select>
      </div>

      <div class="col-md-6" id="precioBlock">
        <label class="form-label fw-semibold">Monto (COP)</label>
        <input type="number" step="0.01" name="monto" class="form-control rounded-pill" value="0">
      </div>

      <div class="col-md-6" id="galonBlock" style="display:none">
        <label class="form-label fw-semibold">Galones</label>
        <input type="number" step="0.001" name="galones" class="form-control rounded-pill" value="0">
        <div class="text-muted small mt-1">1 punto por cada galón entero</div>
      </div>

      <div class="col-12">
        <button type="submit" name="recargar" class="btn btn-primary btn-login">
          Procesar recarga
        </button>
      </div>

    </form>

  </div>

</div>

<script>
function toggleFields(v) {
  document.getElementById("precioBlock").style.display = (v === "precio") ? "block" : "none";
  document.getElementById("galonBlock").style.display = (v === "galon") ? "block" : "none";
}
</script>

</body>
</html>
