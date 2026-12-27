<?php
session_name('LOGINV3SESSID');
session_start();

# Verificar que el usuario haya superado el primer factor
if (!isset($_SESSION['id_usuario_pendiente'])) {
    header('Location: login-form.php');
    exit;
}

# Verificar el tiempo disponible para ingresar el código
if (time() - ($_SESSION['totp_inicio'] ?? 0) > 300) {

    unset(
        $_SESSION['id_usuario_pendiente'],
        $_SESSION['totp_inicio'],
        $_SESSION['totp_intentos']
    );

    $_SESSION['error'] = 'El tiempo de verificación ha expirado';

    header('Location: login-form.php');
    exit;
}

# Recuperar mensaje de error
$error = $_SESSION['error_totp'] ?? '';
unset($_SESSION['error_totp']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificación en dos pasos</title>
</head>
<body>

    <h1>Verificación en dos pasos</h1>

    <p>Ingresa el código de seis dígitos generado por
       tu aplicación de autenticación.</p>

    <?php if ($error !== ''): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="verificar-totp.php" method="POST">

        <label for="codigo">Código de verificación:</label>

        <br><br>

        <input
            type="text"
            id="codigo"
            name="codigo"
            inputmode="numeric"
            autocomplete="one-time-code"
            pattern="[0-9]{6}"
            maxlength="6"
            required
            autofocus
        >

        <br><br>

        <button type="submit">Verificar código</button>

        <a href="cerrar-sesion.php">Cancelar</a>

    </form>

</body>
</html>