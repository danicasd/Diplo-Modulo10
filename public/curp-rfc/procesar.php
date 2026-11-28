<?php

// Verificar el método de la petición
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Obtener los datos
$curp = filter_input(INPUT_POST, 'curp', FILTER_UNSAFE_RAW);
$rfc = filter_input(INPUT_POST, 'rfc', FILTER_UNSAFE_RAW);

// Normalizar los datos
$curp = is_string($curp) ? strtoupper(trim($curp)) : '';
$rfc = is_string($rfc) ? strtoupper(trim($rfc)) : '';

// Expresiones regulares
$regexCurp = '/\A[A-Z]{4}[0-9]{2}(0[1-9]|1[0-2])(0[1-9]|[12][0-9]|3[01])[HM][A-Z]{5}[A-Z0-9][0-9]\z/';

$regexRfc = '/\A[A-ZÑ&]{4}[0-9]{2}(0[1-9]|1[0-2])(0[1-9]|[12][0-9]|3[01])([A-Z0-9]{3})?\z/u';

// Arreglo de errores
$errores = [];

// Validar CURP
if (preg_match($regexCurp, $curp) !== 1) {
    $errores[] = 'La CURP no tiene un formato válido.';
}

// Validar RFC
if (preg_match($regexRfc, $rfc) !== 1) {
    $errores[] = 'El RFC no tiene un formato válido.';
}

// Determinar qué página mostrar
if (empty($errores)) {
    require 'resultado.php';
} else {
    require 'form.php';
}