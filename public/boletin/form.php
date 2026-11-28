<?php

//inicialización de variables
$errores = $errores ?? []; //mensajes de error
$nombre = $nombre ?? '';//nombre
$email = $email ?? '';//mail
$edad = $edad ?? '';//edad

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro al boletín</title>
</head>
<body>

    <h1>Formulario de registro al boletín</h1>

    <p>Solo para personas de 18 a 99 años.</p>

    <!-- mostrar los errores -->
    <?php if (!empty($errores)): ?>

        <ul style="color: red;">
            <?php foreach ($errores as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>

    <?php endif; ?>

    <!-- configuración del formulario -->
    <form method="POST" action="procesar.php">

        <label for="nombre">Nombre completo:</label>
        <br>
        <input type="text" id="nombre" name="nombre"
               value="<?php echo $nombre; ?>">
        <br><br>

        <label for="email">Dirección de correo electrónico:</label>
        <br>
        <input type="text" id="email" name="email"
               value="<?php echo $email; ?>">
        <br><br>

        <label for="edad">Edad:</label>
        <br>
        <input type="text" id="edad" name="edad"
               value="<?php echo $edad; ?>">
        <br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>