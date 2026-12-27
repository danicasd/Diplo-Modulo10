<?php
session_start();
if (empty($_SESSION['csrf_registro'])) {
    $_SESSION['csrf_registro'] = bin2hex(random_bytes(32));
}

$error = $_SESSION['registro_error'] ?? '';
$datos = $_SESSION['registro_datos'] ?? [];

unset($_SESSION['registro_error']);
unset($_SESSION['registro_datos']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuarios</title>
</head>
<body>

    <h1>Registro de usuarios</h1>

    <?php if ($error !== ''): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="registrar-usuario.php" method="POST">
        
        <input type="hidden"
       name="csrf_token"
       value="<?= htmlspecialchars($_SESSION['csrf_registro'], ENT_QUOTES, 'UTF-8') ?>">

        <p>
            <label for="nombre">Nombre:</label><br>
            <input type="text"
                   id="nombre"
                   name="nombre"
                   maxlength="40"
                   value="<?= htmlspecialchars($datos['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required>
        </p>

        <p>
            <label for="apellidos">Apellidos:</label><br>
            <input type="text"
                   id="apellidos"
                   name="apellidos"
                   maxlength="40"
                   value="<?= htmlspecialchars($datos['apellidos'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required>
        </p>

        <p>
            <label for="email">Email:</label><br>
            <input type="email"
                   id="email"
                   name="email"
                   maxlength="200"
                   value="<?= htmlspecialchars($datos['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                   required>
        </p>

        <p>
            <label for="password">Contraseña:</label><br>
            <input type="password"
                   id="password"
                   name="password"
                   minlength="12"
                   autocomplete="new-password"
                   required>
        </p>

        <p>
            <label for="confirmacion">Confirmar contraseña:</label><br>
            <input type="password"
                   id="confirmacion"
                   name="confirmacion"
                   minlength="12"
                   autocomplete="new-password"
                   required>
        </p>

        <button type="submit">Registrarse</button>

    </form>

    <p>La contraseña debe contener al menos 12 caracteres.</p>

    <p>
        <a href="login-form.php">Regresar al inicio de sesión</a>
    </p>

</body>
</html>