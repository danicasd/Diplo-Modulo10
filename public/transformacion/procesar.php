<?php

session_start();

// Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: form.php');
    exit;
}

// Eliminar resultados de envíos anteriores
unset($_SESSION['resultado_correos']);

// Arreglo para almacenar los errores
$errores = [];

// Recuperar los datos originales
$correoOriginal = $_POST['correo'] ?? '';
$claveOriginal = $_POST['clave'] ?? '';

$correoOriginal = is_string($correoOriginal)
    ? $correoOriginal
    : '';

$claveOriginal = is_string($claveOriginal)
    ? $claveOriginal
    : '';

// Validar el correo electrónico
$correo = filter_input(
    INPUT_POST,
    'correo',
    FILTER_VALIDATE_EMAIL
);

// Validar la clave numérica
$clave = filter_input(
    INPUT_POST,
    'clave',
    FILTER_VALIDATE_INT,
    [
        'options' => [
            'min_range' => 1,
            'max_range' => 999999
        ]
    ]
);

// Validar que el correo sea obligatorio
if (trim($correoOriginal) === '') {

    $errores['correo'] =
        'El correo electrónico es obligatorio';

} elseif ($correo === false || $correo === null) {

    $errores['correo'] =
        'El formato del correo electrónico es inválido';
}

// Validar que la clave sea obligatoria
if (trim($claveOriginal) === '') {

    $errores['clave'] =
        'La clave numérica es obligatoria';

} elseif ($clave === false || $clave === null) {

    $errores['clave'] =
        'La clave debe ser un entero entre 1 y 999999';
}

// Si existen errores, regresar al formulario
if (!empty($errores)) {

    $_SESSION['errores_correos'] = $errores;

    $_SESSION['datos_correos'] = [
        'correo' => $correoOriginal,
        'clave' => $claveOriginal
    ];

    header('Location: form.php', true, 303);
    exit;
}

// Transformar el correo a minúsculas
$correoTransformado = strtolower($correo);

// Completar la clave con ceros a la izquierda
$claveTransformada = str_pad(
    (string) $clave,
    6,
    '0',
    STR_PAD_LEFT
);

// Guardar los resultados en la sesión
$_SESSION['resultado_correos'] = [
    'correo' => $correoTransformado,
    'clave' => $claveTransformada
];

// Redirigir a la página de resultados
header('Location: resultado.php', true, 303);
exit;