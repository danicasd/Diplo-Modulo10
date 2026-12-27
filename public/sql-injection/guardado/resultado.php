<?php
session_start();

if (empty($_SESSION['contenido'])) {
    header('Location: form.php');
    exit;
}

$contenido = $_SESSION['contenido'];
// Escapar todo el contenido HTML
$contenidoSeguro = htmlspecialchars(
    $contenido,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

// Restaurar únicamente las etiquetas permitidas sin atributos
$contenidoSeguro = preg_replace(
    '/&lt;(\/?(?:b|i|p|br|ul|ol|li))&gt;/i',
    '<$1>',
    $contenidoSeguro
);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nota guardada</title>
</head>
<body>
    <h1>La nota ha sido guardada exitosamente</h1>
    <div><?php echo $contenidoSeguro; ?></div>
    <p><a href="form.php">Regresar al formulario</a></p>
</body>
</html>
