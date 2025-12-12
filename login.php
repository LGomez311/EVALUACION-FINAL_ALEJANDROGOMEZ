<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Gasolinera</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/estilos.css" rel="stylesheet">
</head>

<body>

  <div class="login-container">

  
    <div class="login-left d-none d-md-flex">
      <div class="text-center text-white">
        <h1 class="fw-bold">GASOLINERA</h1>
        <p>Sistema de control y gestión</p>
      </div>
    </div>


    <div class="login-right">
      <div class="form-box">

        <h2 class="text-center fw-bold mb-4">Bienvenido</h2>

        <form action="controller/inicio.php" method="POST">

          <label class="fw-semibold">Documento (cédula)</label>
          <input class="form-control input-custom" name="documento" required>

          <label class="fw-semibold mt-3">Contraseña</label>
          <input type="password" class="form-control input-custom" name="clave" required>

          <button type="submit" name="inicio" class="btn btn-primary btn-login">Ingresar</button>

        </form>

      </div>
    </div>

  </div>

</body>

</html>