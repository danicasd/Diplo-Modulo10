<?php

session_start();

// Verificar que existan resultados
if (!isset($_SESSION['resultado_correos'])) {

    header('Location: form.php');
    exit;
}

// Recuperar los resultados
$resultado = $_SESSION['resultado_correos'];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>

<body>

    <h1>Resultado</h1>

    <p>
        Correo electrónico:
        <?= htmlspecialchars($resultado['correo']) ?>
    </p>

    <p>
        Clave numérica:
        <?= htmlspecialchars($resultado['clave']) ?>
    </p>

    <a href="form.php">
        Volver al formulario
    </a>

</body>
</html>