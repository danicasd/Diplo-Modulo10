<?php

// Evitar el acceso directo al resultado
if (!isset($errores, $nombre, $email, $edad) || !empty($errores)) {
    header('Location: form.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro exitoso</title>
</head>
<body>

    <h1>Registro exitoso</h1>

    <ul>
        <li>Email: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></li>
        <li>Edad: <?php echo $edad; ?></li>
        <li>Nombre: <?php echo $nombre; ?></li>
    </ul>

    <a href="form.php">Volver al formulario</a>

</body>
</html>