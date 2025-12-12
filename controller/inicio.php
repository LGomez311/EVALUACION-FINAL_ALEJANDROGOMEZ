<?php
session_start();
require_once(__DIR__ . "/../db/conection.php");

$db = new Database();
$con = $db->conectar();

if (isset($_POST['inicio'])) {

    $documento = trim($_POST['documento']);
    $clave     = $_POST['clave'];


    $stmt = $con->prepare("SELECT * FROM usuarios WHERE documento = ?");
    $stmt->execute([$documento]);
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($fila && password_verify($clave, $fila['password'])) {


        $_SESSION['doc_user'] = $fila['documento'];
        $_SESSION['tipo']     = intval($fila['rol_id']);
        $_SESSION['usuario']  = $fila['usuario'];

        if ($_SESSION['tipo'] === 1) {
            header('Location: ../model/admin/index.php');
            exit();
        } elseif ($_SESSION['tipo'] === 2) {
            header('Location: ../model/user/index.php');
            exit();
        } else {
            echo "<script>alert('Rol inválido'); window.location='../login.php';</script>";
            exit();
        }

    } else {
        echo "<script>alert('Documento o contraseña incorrectos'); window.location='../login.php';</script>";
        exit();
    }
}

header('Location: ../login.php');
exit();
