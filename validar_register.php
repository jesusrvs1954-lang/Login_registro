<?php
session_start();
require_once "conexion.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: register.php");
    exit;
}

$nombre = trim($_POST['nombre']);
$apellido = trim($_POST['apellido']);
$correo = trim($_POST['correo']);
$telefono = trim($_POST['telefono']);
$fecha_nacimiento = trim($_POST['fecha_nacimiento']);
$password = $_POST['password'];
$confirmar = $_POST['confirmar'];

$datosFormulario = array(
    'nombre' => $nombre,
    'apellido' => $apellido,
    'correo' => $correo,
    'telefono' => $telefono,
    'fecha_nacimiento' => $fecha_nacimiento
);

$errores = array();

if (empty($nombre)) {
    $errores[] = "El nombre es obligatorio";
} else {
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $nombre)) {
        $errores[] = "El nombre solo puede tener letras";
    }
}

if (empty($apellido)) {
    $errores[] = "El apellido es obligatorio";
} else {
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/', $apellido)) {
        $errores[] = "El apellido solo puede tener letras";
    }
}

if (empty($correo)) {
    $errores[] = "El correo es obligatorio";
} else {
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El correo no es valido";
    }
}

if (empty($telefono)) {
    $errores[] = "El telefono es obligatorio";
} else {
    if (!preg_match('/^[0-9]{7,15}$/', $telefono)) {
        $errores[] = "El telefono debe tener entre 7 y 15 numeros";
    }
}

if (empty($fecha_nacimiento)) {
    $errores[] = "La fecha de nacimiento es obligatoria";
}

if (empty($password)) {
    $errores[] = "La contraseña es obligatoria";
} else {
    if (strlen($password) < 8) {
        $errores[] = "La contraseña debe tener minimo 8 caracteres";
    }
    if (!preg_match('/[A-Z]/', $password)) {
        $errores[] = "La contraseña debe tener una mayuscula";
    }
    if (!preg_match('/[a-z]/', $password)) {
        $errores[] = "La contraseña debe tener una minuscula";
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errores[] = "La contraseña debe tener un numero";
    }
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errores[] = "La contraseña debe tener un simbolo";
    }
}

if ($password != $confirmar) {
    $errores[] = "Las contraseñas no coinciden";
}

if (count($errores) > 0) {
    $_SESSION['errores'] = $errores;
    $_SESSION['datos'] = $datosFormulario;
    header("Location: register.php");
    exit;
}

$sql_verificar = "SELECT id FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql_verificar);
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $errores = array("Ese correo ya esta registrado");
    $_SESSION['errores'] = $errores;
    $_SESSION['datos'] = $datosFormulario;
    header("Location: register.php");
    exit;
}
$stmt->close();

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$sql_insertar = "INSERT INTO usuarios (nombre, apellido, correo, telefono, fecha_nacimiento, password) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conexion->prepare($sql_insertar);
$stmt->bind_param("ssssss", $nombre, $apellido, $correo, $telefono, $fecha_nacimiento, $password_hash);

if ($stmt->execute()) {
    $_SESSION['exito'] = "Cuenta creada correctamente";
    header("Location: login.php");
    exit;
} else {
    $errores = array("Error al guardar los datos");
    $_SESSION['errores'] = $errores;
    header("Location: register.php");
    exit;
}
?>