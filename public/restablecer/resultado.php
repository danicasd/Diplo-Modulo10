<?php

session_start();

// Verificar que el restablecimiento haya sido exitoso.
if (empty($_SESSION['reset_exitoso'])) {
    header('Location: index.php');
    exit;
}

unset($_SESSION['reset_exitoso']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contraseña actualizada</title>
</head>
<body>

    <h1>Contraseña actualizada</h1>

    <p>Tu contraseña se ha restablecido correctamente.</p>

    <p>
        <a href="../login-v4/login-form.php">
            Iniciar sesión
        </a>
    </p>

</body>
</html>