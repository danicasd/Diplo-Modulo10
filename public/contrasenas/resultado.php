<?php

// Evitar el acceso directo al resultado
if (!isset($errores, $newPassword, $confirmPassword) || !empty($errores)) {
    header('Location: form.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contraseña válida</title>
</head>
<body>

    <h1>Contraseña creada exitosamente</h1>

    <p>La contraseña cumple con todos los requisitos establecidos.</p>

    <p>La confirmación de la contraseña es correcta.</p>

    <a href="form.php">Volver al formulario</a>

</body>
</html>