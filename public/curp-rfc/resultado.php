<?php

// Evitar el acceso directo al resultado
if (!isset($errores, $curp, $rfc) || !empty($errores)) {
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

    <h1>Registro de CURP y RFC exitoso</h1>

    <ul>
        <li>
            CURP: <?php echo htmlspecialchars($curp, ENT_QUOTES, 'UTF-8'); ?>
        </li>

        <li>
            RFC: <?php echo htmlspecialchars($rfc, ENT_QUOTES, 'UTF-8'); ?>
        </li>
    </ul>

    <a href="form.php">Volver al formulario de captura</a>

</body>
</html>