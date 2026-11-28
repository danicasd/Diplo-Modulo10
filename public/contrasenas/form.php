<?php

$errores = $errores ?? [];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear contraseña</title>
</head>
<body>

    <h1>Formulario para crear contraseñas</h1>

    <?php if (!empty($errores)): ?>

        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <form method="POST" action="procesar.php">

        <label for="password">Crea tu contraseña:</label>
        <br>
        <input type="password" id="password" name="password">
        <br><br>

        <label for="confirmacion">Confirma tu contraseña:</label>
        <br>
        <input type="password" id="confirmacion" name="confirmacion">
        <br><br>

        <p>Consideraciones: La contraseña debe contener:</p>

        <ul>
            <li>Al menos una letra minúscula.</li>
            <li>Al menos una letra mayúscula.</li>
            <li>Al menos un número.</li>
            <li>Al menos un carácter especial.</li>
            <li>No contener espacios en blanco ni saltos de línea.</li>
            <li>Tener entre 8 y 24 caracteres.</li>
        </ul>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>