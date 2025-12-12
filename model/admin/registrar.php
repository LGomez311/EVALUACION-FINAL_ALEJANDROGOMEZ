<?php
session_start();

if (!isset($_SESSION['tipo']) || $_SESSION['tipo'] != 1) {
    header('Location: ../../login.php');
    exit();
}
require_once('../../db/conection.php');
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registrar'])) {
    $documento = trim($_POST['documento']);
    $usuario = trim($_POST['usuario']);
    $rol = intval($_POST['rol']);

    if ($documento === '' || $usuario === '') {
        $msg = 'Complete todos los campos.';
    } else {
        $db = new Database(); 
        $con = $db->conectar();

        $password = password_hash($documento, PASSWORD_DEFAULT);

        try {
            $stmt = $con->prepare('INSERT INTO usuarios (documento, usuario, password, rol_id) VALUES (?,?,?,?)');
            $stmt->execute([$documento, $usuario, $password, $rol]);
            $msg = 'Usuario registrado correctamente.';
        } catch (Exception $e) {
            $msg = 'Error: ya existe un usuario con ese documento o nombre.';
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registrar Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../css/estilos.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
  <a href="index.php" class="btn btn-primary shadow-sm rounded-pill px-4 py-2 mb-3">&larr; Volver</a>

  <div class="row justify-content-center">
    <div class="col-12 col-md-6 registrar-wrapper">

      <div class="registrar-card">

        <h4 class="registrar-title">Registrar Usuario</h4>

        <?php if($msg): ?>
          <div class="alert alert-info"><?=htmlspecialchars($msg)?></div>
        <?php endif; ?>

        <form method="post">
          <div class="mb-3">
            <label class="form-label">Documento (cédula)</label>
            <input class="form-control" type="number" name="documento" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Usuario (nombre)</label>
            <input class="form-control" type="text" name="usuario" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Rol</label>
            <select name="rol" class="form-select">
              <option value="1">Administrador</option>
              <option value="2" selected>Usuario</option>
            </select>
          </div>

          <button class= "btn btn-primary btn-login" 
                  name="registrar" type="submit">
            Registrar
          </button>

        </form>
      </div>

    </div>
  </div>
</div>


</body>
</html>
