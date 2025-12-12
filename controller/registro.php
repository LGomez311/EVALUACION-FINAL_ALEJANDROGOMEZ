<?php
require_once(__DIR__ . '/../db/conection.php');
$db = new Database();
$con = $db->conectar();
if (isset($_POST['registrar'])) {
    $documento = trim($_POST['documento']);
    $usuario = trim($_POST['usuario']);
    $rol = intval($_POST['rol']);
    if ($documento === '' || $usuario === '') {
        echo "<script>alert('Complete los campos'); window.location='../registro.php';</script>";
        exit();
    }
    $password = password_hash($documento, PASSWORD_DEFAULT);
    try {
        $stmt = $con->prepare('INSERT INTO usuarios (documento, usuario, password, rol_id) VALUES (?,?,?,?)');
        $stmt->execute([$documento, $usuario, $password, $rol]);
        echo "<script>alert('Registro exitoso'); window.location='../login.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('Error: documento o usuario ya registrado'); window.location='../registro.php';</script>";
    }
} else {
    header('Location: ../registro.php');
    exit();
}
