<?php

$errores = $errores ?? [];
$curp = $curp ?? '';
$rfc = $rfc ?? '';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de CURP y RFC</title>
</head>
<body>

    <h1>Formulario de registro con CURP y RFC</h1>

    <?php if (!empty($errores)): ?>

        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <form method="POST" action="procesar.php">

        <label for="curp">CURP:</label>
        <br>
        <input type="text" id="curp" name="curp"
               value="<?php echo htmlspecialchars($curp, ENT_QUOTES, 'UTF-8'); ?>">
        <br><br>

        <label for="rfc">RFC:</label>
        <br>
        <input type="text" id="rfc" name="rfc"
               value="<?php echo htmlspecialchars($rfc, ENT_QUOTES, 'UTF-8'); ?>">
        <br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>