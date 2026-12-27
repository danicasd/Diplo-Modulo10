<?php

# Obtener la fecha y hora actuales
$finalizada = time();

# Construir los parámetros de la URL
$parametros = http_build_query([
    'finalizada' => $finalizada
]);

# Construir la URL del login
$login_url = "login.php?" . $parametros;

# Redirigir al usuario
header('Location: ' . $login_url);
exit;