<?php

// Verificar el método de la petición
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Validar correo electrónico
$email = filter_input(
    INPUT_POST,
    'email',
    FILTER_VALIDATE_EMAIL
);

// Validar edad
$edad = filter_input(
    INPUT_POST,
    'edad',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 18,
            'max_range' => 99
        ]
    ]
);

// Sanitizar nombre
$nombre = filter_input(
    INPUT_POST,
    'nombre',
    FILTER_SANITIZE_SPECIAL_CHARS
);

// Arreglo para almacenar errores
$errores = [];

if ($email === null || $email === false) {
    $errores[] = 'La dirección de correo electrónico no es válida.';
}

if ($edad === null || $edad === false) {
    $errores[] = 'La edad debe estar entre 18 y 99 años.';
}

if ($nombre === null || $nombre === false || trim($nombre) === '') {
    $errores[] = 'El nombre es obligatorio.';
}

// Determinar qué página mostrar
if (empty($errores)) {

    require 'resultado.php';

} else {

    // Recuperar los valores ingresados
    $email = filter_input(
        INPUT_POST,
        'email',
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    $edad = filter_input(
        INPUT_POST,
        'edad',
        FILTER_SANITIZE_SPECIAL_CHARS
    );

    require 'form.php';
}