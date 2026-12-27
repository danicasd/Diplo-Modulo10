<?php

$correos = [
    'juanb@noexiste.mail.com.mx',
    'ana(123)@ noexiste.mail.com.mx',
    'pedro@@mail.com.mx',
    'victoria@mail.com.mx',
    '@mail.com.mx',
    'felix_jk@mail.com.mx\n',
    'paola @ mail.com.mx',
    'arturo@prueba.com.mx,'
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Limpiar correos</title>

    <style>
        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
        }

        .ok {
            background-color: green;
            color: white;
            font-weight: bold;
        }

        .revisar {
            background-color: orange;
            color: white;
            font-weight: bold;
        }

        .invalido {
            background-color: darkred;
            color: white;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>Limpiar correos</h1>

    <table>
        <thead>
            <tr>
                <th>Original</th>
                <th>Limpio</th>
                <th>Validado</th>
                <th>Estatus</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($correos as $correo): ?>

                <?php

                // Limpiar el correo electrónico
                $limpio = filter_var(
                    $correo,
                    FILTER_SANITIZE_EMAIL
                );

                // Validar el correo original
                $originalValido = filter_var(
                    $correo,
                    FILTER_VALIDATE_EMAIL
                );

                // Validar el correo limpio
                $validado = filter_var(
                    $limpio,
                    FILTER_VALIDATE_EMAIL
                );

                // Determinar el estatus
                if ($originalValido !== false) {

                    $estatus = 'OK';
                    $clase = 'ok';

                } elseif ($validado !== false) {

                    $estatus = 'REVISAR';
                    $clase = 'revisar';

                } else {

                    $estatus = 'INVÁLIDO';
                    $clase = 'invalido';

                }

                ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($correo) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($limpio) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($validado === false
                            ? ''
                            : $validado) ?>
                    </td>

                    <td class="<?= $clase ?>">
                        <?= $estatus ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>

</body>
</html>