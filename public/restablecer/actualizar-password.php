<?php

session_start();

// Verificar que la solicitud sea POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Recuperar los datos del formulario.
$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirmacion = $_POST['confirmacion'] ?? '';

// Validar el formato del token.
if (!is_string($token) ||
    !preg_match('/\A[a-f0-9]{64}\z/', $token)) {

    exit('El token proporcionado es inválido');
}

// Función para regresar al formulario si existe un error.
function regresarConError($mensaje, $token)
{
    $_SESSION['reset_error'] = $mensaje;

    header(
        'Location: reset-password.php?token=' . urlencode($token),
        true,
        303
    );

    exit;
}

// Validar los campos obligatorios.
if (!is_string($password) ||
    !is_string($confirmacion) ||
    $password === '' ||
    $confirmacion === '') {

    regresarConError('Todos los campos son obligatorios.', $token);
}

// Validar la longitud de la contraseña.
if (mb_strlen($password) < 12) {
    regresarConError(
        'La contraseña debe contener al menos 12 caracteres.',
        $token
    );
}

// Validar el límite de bcrypt.
if (strlen($password) > 72 || str_contains($password, "\0")) {
    regresarConError(
        'La contraseña contiene datos no admitidos o supera los 72 bytes.',
        $token
    );
}

// Verificar que las contraseñas coincidan.
if ($password !== $confirmacion) {
    regresarConError('Las contraseñas no coinciden.', $token);
}

// Validar contraseñas comunes.
$contrasenasComunes = [
    '123456789012',
    'password1234',
    'qwerty123456',
    'abcdefghijkl',
    '123456789123'
];

if (in_array(strtolower($password), $contrasenasComunes, true)) {
    regresarConError('La contraseña es demasiado común.', $token);
}

// Generar el hash del token recibido.
$token_hash = hash('sha256', $token);

// Establecer la conexión con PostgreSQL.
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

    // Identificar al propietario del token.
    $stmt = $pdo->prepare(
        "SELECT id_usuario
         FROM token_restablecimiento
         WHERE token_hash = :token_hash"
    );

    $stmt->execute([
        'token_hash' => $token_hash
    ]);

    $usuario = $stmt->fetch();

    if ($usuario === false) {
        exit('El token proporcionado es inválido');
    }

    // Iniciar una transacción.
    $pdo->beginTransaction();

    // Bloquear el usuario durante la actualización.
    $stmt = $pdo->prepare(
        "SELECT id_usuario
         FROM usuario
         WHERE id_usuario = :id_usuario
         FOR UPDATE"
    );

    $stmt->execute([
        'id_usuario' => $usuario['id_usuario']
    ]);

    // Verificar nuevamente la validez del token.
    $stmt = $pdo->prepare(
        "SELECT id_token, id_usuario
         FROM token_restablecimiento
         WHERE token_hash = :token_hash
         AND utilizado = FALSE
         AND expires_at > clock_timestamp()
         FOR UPDATE"
    );

    $stmt->execute([
        'token_hash' => $token_hash
    ]);

    $registro = $stmt->fetch();

    if ($registro === false) {
        $pdo->rollBack();
        exit('El token proporcionado es inválido');
    }

    // Generar el hash de la nueva contraseña.
    $nuevo_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Actualizar la contraseña del usuario.
    $stmt = $pdo->prepare(
        "UPDATE usuario
        SET passwd = :passwd,
            updated_at = CURRENT_TIMESTAMP,
            session_version = session_version + 1
        WHERE id_usuario = :id_usuario"
    );

    $stmt->execute([
        'passwd' => $nuevo_hash,
        'id_usuario' => $registro['id_usuario']
    ]);

    // Invalidar todos los tokens del usuario.
    $stmt = $pdo->prepare(
        "UPDATE token_restablecimiento
         SET utilizado = TRUE
         WHERE id_usuario = :id_usuario
         AND utilizado = FALSE"
    );

    $stmt->execute([
        'id_usuario' => $registro['id_usuario']
    ]);

    // Confirmar los cambios.
    $pdo->commit();

} catch (Exception $ex) {

    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Error al restablecer la contraseña.');

    regresarConError(
        'No fue posible actualizar la contraseña.',
        $token
    );
}

// Confirmar el restablecimiento exitoso.
$_SESSION['reset_exitoso'] = true;

header('Location: resultado.php', true, 303);
exit;