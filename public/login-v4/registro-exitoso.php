<?php

session_start();

// Verificar que exista un registro exitoso.
if (empty($_SESSION['registro_exitoso'])) {
    header('Location: registro-form.php');
    exit;
}

// Eliminar la confirmación de la sesión.
unset($_SESSION['registro_exitoso']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>

    <h1>Registro exitoso</h1>

    <p>El usuario ha sido registrado correctamente.</p>

    <p>
        <a href="login-form.php">Iniciar sesión</a>
    </p>

</body>
</html>