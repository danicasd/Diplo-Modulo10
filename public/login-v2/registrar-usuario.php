<?php

session_start();

// Verificar que la petición sea POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registro-form.php');
    exit;
}

$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['csrf_registro']) ||
    !hash_equals($_SESSION['csrf_registro'], $token)
) {
    $_SESSION['registro_error'] = 'Solicitud no válida.';

    header('Location: registro-form.php', true, 303);
    exit;
}

// Recuperar los datos del formulario.
$nombre = trim(filter_input(INPUT_POST, 'nombre') ?? '');
$apellidos = trim(filter_input(INPUT_POST, 'apellidos') ?? '');
$email = trim(filter_input(INPUT_POST, 'email') ?? '');
$password = filter_input(INPUT_POST, 'password') ?? '';
$confirmacion = filter_input(INPUT_POST, 'confirmacion') ?? '';

// Conservar únicamente los datos no sensibles.
$_SESSION['registro_datos'] = [
    'nombre' => $nombre,
    'apellidos' => $apellidos,
    'email' => $email
];

// Función para regresar al formulario cuando exista un error.
function regresarConError($mensaje)
{
    $_SESSION['registro_error'] = $mensaje;
    header('Location: registro-form.php', true, 303);
    exit;
}

// Validar campos obligatorios.
if (
    $nombre === '' ||
    $apellidos === '' ||
    $email === '' ||
    $password === '' ||
    $confirmacion === ''
) {
    regresarConError('Todos los campos son obligatorios.');
}

// Validar longitud del nombre y apellidos.
if (mb_strlen($nombre) > 40 || mb_strlen($apellidos) > 40) {
    regresarConError(
        'El nombre y los apellidos deben tener máximo 40 caracteres.'
    );
}

// Validar el correo electrónico.
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 200) {
    regresarConError('El correo electrónico no es válido.');
}

// Validar longitud de la contraseña.
if (mb_strlen($password) < 12) {
    regresarConError(
        'La contraseña debe contener al menos 12 caracteres.'
    );
}

// Evitar superar el límite de bcrypt.
if (strlen($password) > 72 || str_contains($password, "\0")) {
    regresarConError('La contraseña contiene datos no admitidos o supera los 72 bytes.');
}

// Verificar que ambas contraseñas coincidan.
if ($password !== $confirmacion) {
    regresarConError('Las contraseñas no coinciden.');
}

// Validar algunas contraseñas comunes.
$contrasenasComunes = [
    '123456789012',
    'password1234',
    'qwerty123456',
    'abcdefghijkl',
    '123456789123'
];

if (in_array(strtolower($password), $contrasenasComunes, true)) {
    regresarConError('La contraseña es demasiado común.');
}

// Generar el hash de la contraseña.
$hash = password_hash($password, PASSWORD_DEFAULT);

// Configuración de la conexión.
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

try {

    $pdo = new PDO(
        $dsn,
        'postgres',
        'Password123.',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );

    // Insertar el nuevo usuario mediante una sentencia preparada.
    $sql = "INSERT INTO usuario (nombre, apellidos, email, passwd)
            VALUES (:nombre, :apellidos, :email, :passwd)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nombre' => $nombre,
        ':apellidos' => $apellidos,
        ':email' => $email,
        ':passwd' => $hash
    ]);

} catch (PDOException $ex) {

    if ($ex->getCode() === '23505') {
        regresarConError('No fue posible registrar este correo electrónico.');
    }

    regresarConError('Ocurrió un error al registrar el usuario.');
}

// Eliminar los datos temporales del formulario.
unset($_SESSION['registro_datos']);
unset($_SESSION['registro_error']);

// Eliminar el token CSRF utilizado.
unset($_SESSION['csrf_registro']);

// Confirmar el registro exitoso.
$_SESSION['registro_exitoso'] = true;

// Redirigir mediante el patrón Post-Redirect-Get.
header('Location: registro-exitoso.php', true, 303);
exit;