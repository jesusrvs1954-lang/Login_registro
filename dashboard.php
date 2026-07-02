<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$nombre = $_SESSION['nombre'];
$apellido = $_SESSION['apellido'];
$correo = $_SESSION['correo'];
$telefono = $_SESSION['telefono'];
$fecha_nacimiento = $_SESSION['fecha_nacimiento'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .barra {
            background: #4f46e5;
            color: white;
            padding: 15px 25px;
        }
        .caja {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,0.08);
            margin-top: 30px;
        }
    </style>
</head>
<body>

<div class="barra d-flex justify-content-between align-items-center">
    <h4 class="m-0">Mi sistema</h4>
    <a href="logout.php" class="btn btn-light btn-sm">Cerrar sesion</a>
</div>

<div class="container">
    <div class="caja">
        <h3>Bienvenido <?php echo $nombre; ?></h3>
        <p class="text-muted">Has iniciado sesion correctamente</p>
        <hr>
        <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
        <p><strong>Apellido:</strong> <?php echo $apellido; ?></p>
        <p><strong>Correo:</strong> <?php echo $correo; ?></p>
        <p><strong>Telefono:</strong> <?php echo $telefono; ?></p>
        <p><strong>Fecha de nacimiento:</strong> <?php echo $fecha_nacimiento; ?></p>
    </div>
</div>

</body>
</html>