<?php
session_start();

if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit;
}

$errores = $_SESSION['errores'] ?? [];
$exito = $_SESSION['exito'] ?? "";
$datos = $_SESSION['datos'] ?? [];

unset($_SESSION['errores'], $_SESSION['exito'], $_SESSION['datos']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
body {
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Segoe UI', sans-serif;
}

.caja-login {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    width: 100%;
    max-width: 420px;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    border: 1px solid rgba(255,255,255,0.3);
}

.titulo {
    text-align: center;
    margin-bottom: 20px;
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

<div class="caja-login">
    <h2 class="titulo">Iniciar sesion</h2>
    <p class="text-center text-muted">Ingresa tus datos</p>

    <?php if ($exito != "") { ?>
        <div class="alert alert-success"><?php echo $exito; ?></div>
    <?php } ?>

    <?php if (!empty($errores)) { ?>
        <div class="alert alert-danger">
            <?php echo $errores[0]; ?>
        </div>
    <?php } ?>

    <form action="validar_login.php" method="POST">
        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="correo" class="form-control" value="<?php echo $datos['correo'] ?? ''; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary" onclick="mostrarPassword()">Ver</button>
            </div>
        </div>

        <button type="submit" class="btn btn-color text-white w-100">Entrar</button>
    </form>

    <p class="text-center mt-3 mb-0">
        ¿No tienes cuenta? <a href="register.php">Registrate</a>
    </p>
</div>

<script src="login.js"></script>
</body>
</html>
