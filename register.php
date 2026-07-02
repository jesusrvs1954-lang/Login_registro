<?php
session_start();

if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

$errores = array();
if (isset($_SESSION['errores'])) {
    $errores = $_SESSION['errores'];
}

$datos = array();
if (isset($_SESSION['datos'])) {
    $datos = $_SESSION['datos'];
}

$nombreAnterior = "";
if (isset($datos['nombre'])) {
    $nombreAnterior = $datos['nombre'];
}

$apellidoAnterior = "";
if (isset($datos['apellido'])) {
    $apellidoAnterior = $datos['apellido'];
}

$correoAnterior = "";
if (isset($datos['correo'])) {
    $correoAnterior = $datos['correo'];
}

$telefonoAnterior = "";
if (isset($datos['telefono'])) {
    $telefonoAnterior = $datos['telefono'];
}

$fechaAnterior = "";
if (isset($datos['fecha_nacimiento'])) {
    $fechaAnterior = $datos['fecha_nacimiento'];
}

unset($_SESSION['errores']);
unset($_SESSION['datos']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px 0;
    font-family: 'Segoe UI', sans-serif;
}

.caja-register {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    width: 100%;
    max-width: 650px;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    border: 1px solid rgba(255,255,255,0.3);
}

.form-control {
    border-radius: 10px;
    border: 1px solid #ddd;
    padding: 10px 14px;
}

.form-control:focus {
    border-color: #764ba2;
    box-shadow: 0 0 0 0.2rem rgba(118, 75, 162, 0.25);
}

.btn-color {
    background: linear-gradient(135deg, #667eea, #764ba2);
    border: none;
    border-radius: 10px;
    padding: 10px;
    font-weight: 600;
    color: white;
    transition: 0.3s;
}

.btn-color:hover {
    opacity: 0.9;
}

#barra {
    height: 6px;
    width: 0%;
    border-radius: 4px;
    transition: 0.3s;
}

.reglas {
    list-style: none;
    padding: 0;
    font-size: 14px;
    margin-top: 10px;
}

.reglas li {
    color: #999;
    transition: 0.2s;
}

.bien {
    color: #667eea !important;
    font-weight: 500;
}

a {
    color: #764ba2;
    text-decoration: none;
    font-weight: 500;
}

a:hover {
    color: #667eea;
    text-decoration: underline;
}
    </style>
</head>
<body>

<div class="caja-register">
    <h2 class="text-center mb-2">Bienvenido, regístrate</h2>
    <p class="text-center text-muted mb-4">Ingresa tus datos para crear tu cuenta</p>

    <?php if (count($errores) > 0) { ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errores as $error) { ?>
                    <li><?php echo $error; ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form action="validar_register.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Nombres</label>
            <input type="text" name="nombre" class="form-control" value="<?php echo $nombreAnterior; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Apellidos</label>
            <input type="text" name="apellido" class="form-control" value="<?php echo $apellidoAnterior; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo electronico</label>
            <input type="email" name="correo" class="form-control" value="<?php echo $correoAnterior; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Telefono - Celular</label>
            <input type="text" name="telefono" class="form-control" value="<?php echo $telefonoAnterior; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Fecha de nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control" value="<?php echo $fechaAnterior; ?>" required>
        </div>

        <div class="mb-2">
            <label class="form-label">Contraseña</label>
            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="mostrarPassword('password')">Ver</button>
            </div>
        </div>

        <div class="bg-light mb-2" style="height:6px; border-radius:4px;">
            <div id="barra"></div>
        </div>
        <small id="textoBarra" class="text-muted">Escribe una contraseña segura</small>

        <ul class="reglas">
            <li id="r1">✗ Minimo 8 caracteres</li>
            <li id="r2">✗ Una mayuscula</li>
            <li id="r3">✗ Una minuscula</li>
            <li id="r4">✗ Un numero</li>
            <li id="r5">✗ Un simbolo</li>
        </ul>

        <div class="mb-3">
            <label class="form-label">Confirmar contraseña</label>
            <div class="input-group">
                <input type="password" name="confirmar" id="confirmar" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="mostrarPassword('confirmar')">Ver</button>
            </div>
            <small id="coincide"></small>
        </div>

        <button type="submit" class="btn btn-color text-white w-100">Crear cuenta</button>
    </form>

    <a class="text-center mt-3 mb-0" href="login.php">Iniciar sesion</a>

</div>

<script src="register.js"></script>
</body>
</html>