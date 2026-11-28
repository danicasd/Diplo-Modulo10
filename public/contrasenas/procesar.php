<?php

// Verificar el método de la petición
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

// Obtener las contraseñas
$newPassword = filter_input(
    INPUT_POST,
    'password',
    FILTER_UNSAFE_RAW
);

$confirmPassword = filter_input(
    INPUT_POST,
    'confirmacion',
    FILTER_UNSAFE_RAW
);

// Comprobar el tipo de dato
$newPassword = is_string($newPassword) ? $newPassword : '';
$confirmPassword = is_string($confirmPassword) ? $confirmPassword : '';

// Arreglo para almacenar errores
$errores = [];

// Validar que la contraseña no esté vacía
if ($newPassword === '') {

    $errores[] = 'La nueva contraseña es obligatoria.';

} else {

    // Validar longitud mínima
    if (mb_strlen($newPassword, 'UTF-8') < 8) {
        $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    }

    // Validar longitud máxima
    if (mb_strlen($newPassword, 'UTF-8') > 24) {
        $errores[] = 'La contraseña no debe superar los 24 caracteres.';
    }

    // Validar letra minúscula
    if (preg_match('/[a-z]/', $newPassword) !== 1) {
        $errores[] = 'Falta al menos una letra minúscula.';
    }

    // Validar letra mayúscula
    if (preg_match('/[A-Z]/', $newPassword) !== 1) {
        $errores[] = 'Falta al menos una letra mayúscula.';
    }

    // Validar número
    if (preg_match('/[0-9]/', $newPassword) !== 1) {
        $errores[] = 'Falta al menos un número.';
    }

    // Validar carácter especial
    if (preg_match('/[^A-Za-z0-9\s]/u', $newPassword) !== 1) {
        $errores[] = 'Falta al menos un carácter especial.';
    }

    // Validar ausencia de espacios y saltos de línea
    if (preg_match('/\s/u', $newPassword) !== 0) {
        $errores[] = 'La contraseña no puede contener espacios en blanco ni saltos de línea.';
    }
}

// Validar confirmación
if ($confirmPassword === '') {

    $errores[] = 'Debes confirmar tu contraseña.';

} elseif ($newPassword !== $confirmPassword) {

    $errores[] = 'Las contraseñas no coinciden.';
}

// Determinar qué página mostrar
if (empty($errores)) {

    require 'resultado.php';

} else {

    require 'form.php';

}