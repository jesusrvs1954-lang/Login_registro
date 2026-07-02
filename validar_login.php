<?php
session_start();
require_once "conexion.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: login.php");
    exit;
}

$correo = trim($_POST['correo']);
$password = $_POST['password'];

$errores = array();

if (empty($correo)) {
    $errores[] = "El correo es obligatorio";
} else {
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no es valido";
    }
}

if (empty($password)) {
    $errores[] = "La contraseña es obligatoria";
}

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
    $_SESSION['datos'] = array('correo' => $correo);
    header("Location: login.php");
    exit;
}

$sql = "SELECT id, nombre, apellido, correo, telefono, fecha_nacimiento, password FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->bind_result($id, $nombre, $apellido, $correo_db, $telefono, $fecha_nacimiento, $password_hash);
$stmt->fetch();
$stmt->close();

$usuarioEncontrado = false;
if ($id) {
    if (password_verify($password, $password_hash)) {
        $usuarioEncontrado = true;
    }
}

if ($usuarioEncontrado) {

    $_SESSION['id'] = $id;
    $_SESSION['nombre'] = $nombre;
    $_SESSION['apellido'] = $apellido;
    $_SESSION['correo'] = $correo_db;
    $_SESSION['telefono'] = $telefono;
    $_SESSION['fecha_nacimiento'] = $fecha_nacimiento;

    header("Location: dashboard.php");
    exit;
} else {

    $errores = array("Correo o contraseña incorrectos");
    $_SESSION['errores'] = $errores;
    $_SESSION['datos'] = array('correo' => $correo);
    header("Location: login.php");
    exit;
}
?>