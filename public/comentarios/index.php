<?php

$comentario = '';
$error = '';
$enviado = false;
$comentarioSeguro = '';

// Etiquetas HTML permitidas
$etiquetasPermitidas = '<b><i><p><br><ul><ol><li>';

// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recuperar el comentario
    $entrada = $_POST['comentario'] ?? '';
    $comentario = is_string($entrada) ? $entrada : '';

    // Eliminar espacios al inicio y al final
    $comentario = trim($comentario);

    // Validar que el campo no esté vacío
    if ($comentario === '') {

        $error = 'El comentario es obligatorio';

    } else {

        // Eliminar etiquetas no permitidas
        $comentarioLimpio = strip_tags(
            $comentario,
            $etiquetasPermitidas
        );

        // Comprobar si se eliminaron etiquetas
        if ($comentario !== $comentarioLimpio) {

            $error = 'Solo se permiten las etiquetas enlistadas';

        } else {

            // Escapar todo el contenido
            $comentarioSeguro = htmlspecialchars(
                $comentario,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );

            // Restaurar únicamente etiquetas permitidas sin atributos
            $comentarioSeguro = preg_replace(
                '/&lt;(\/?(?:b|i|p|br|ul|ol|li))&gt;/i',
                '<$1>',
                $comentarioSeguro
            );

            $enviado = true;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comentarios</title>

    <style>
        textarea {
            width: 500px;
            height: 100px;
            max-width: 100%;
        }

        .error {
            color: red;
        }

        .indicaciones {
            font-style: italic;
        }
    </style>
</head>

<body>

    <?php if ($enviado): ?>

        <h1>Gracias por tu comentario</h1>

        <div>
            <?= $comentarioSeguro ?>
        </div>

        <p>
            <a href="index.php">Regresar al formulario</a>
        </p>

    <?php else: ?>

        <h1>Comentarios</h1>

        <form method="POST" action="index.php">

            <label for="comentario">
                Ingresa un comentario:
            </label>

            <br><br>

            <textarea
                name="comentario"
                id="comentario"
            ><?= htmlspecialchars($comentario, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></textarea>

            <?php if ($error !== ''): ?>

                <div class="error">
                    <?= htmlspecialchars($error) ?>
                </div>

            <?php endif; ?>

            <p class="indicaciones">
                Se permiten las siguientes etiquetas:
                <?= htmlspecialchars($etiquetasPermitidas) ?>
            </p>

            <button type="submit">Enviar</button>

        </form>

    <?php endif; ?>

</body>
</html>