<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$basedatos = "login_registro";

$conexion = new mysqli($servidor, $usuario, $contrasena, $basedatos);

if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}

$conexion->set_charset("utf8");
?>