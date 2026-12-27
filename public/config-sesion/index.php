<?php

$parametros = [
    'session.use_cookies',
    'session.use_only_cookies',
    'session.use_strict_mode',
    'session.cookie_httponly',
    'session.cookie_secure',
    'session.cookie_samesite',
    'session.cookie_lifetime',
    'session.cookie_domain',
    'session.cookie_partitioned',
    'session.cookie_path'
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configuración de cookies de sesión</title>

    <style>
        table {
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
    </style>
</head>
<body>

    <h2>Variables que controlan la cookie de sesión</h2>

    <table>
        <thead>
            <tr>
                <th>Parámetro</th>
                <th>Valor actual</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach ($parametros as $parametro): ?>

                <tr>
                    <td>
                        <?= htmlspecialchars($parametro) ?>
                    </td>

                    <td>
                        <?php var_dump(ini_get($parametro)); ?>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>
    </table>

</body>
</html>