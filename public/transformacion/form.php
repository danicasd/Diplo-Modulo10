<?php

session_start();

// Recuperar los errores y valores anteriores
$errores = $_SESSION['errores_correos'] ?? [];
$datos = $_SESSION['datos_correos'] ?? [];

// Eliminar los datos temporales de la sesión
unset(
    $_SESSION['errores_correos'],
    $_SESSION['datos_correos']
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>

    <style>
        .error {
            color: red;
        }
    </style>
</head>

<body>

    <h1>Formulario</h1>

    <form action="procesar.php" method="POST">

        <label for="correo">
            Correo electrónico
        </label>

        <br>

        <input
            type="text"
            name="correo"
            id="correo"
            value="<?= htmlspecialchars($datos['correo'] ?? '') ?>"
        >

        <?php if (isset($errores['correo'])): ?>

            <div class="error">
                <?= htmlspecialchars($errores['correo']) ?>
            </div>

        <?php endif; ?>

        <br><br>

        <label for="clave">
            Clave numérica
        </label>

        <br>

        <input
            type="text"
            name="clave"
            id="clave"
            value="<?= htmlspecialchars($datos['clave'] ?? '') ?>"
        >

        <?php if (isset($errores['clave'])): ?>

            <div class="error">
                <?= htmlspecialchars($errores['clave']) ?>
            </div>

        <?php endif; ?>

        <br><br>

        <button type="submit">Enviar</button>

    </form>

</body>
</html>