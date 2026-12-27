<?php
session_name('LOGINV3SESSID');
session_start();

# Cuando no se invoca por POST, regresalo al login
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login-form.php');
    exit;
}

# Recibe los datos y valida
$email_recibido = filter_input(
    INPUT_POST,
    'usr_email',
    FILTER_VALIDATE_EMAIL
);

$password_recibido = $_POST['usr_password'] ?? '';

if ($email_recibido === false ||
    $email_recibido === null ||
    !is_string($password_recibido) ||
    $password_recibido === '') {

    $_SESSION['error'] =
        'Las credenciales ingresadas son incorrectas';

    $_SESSION['usr_email_previo'] =
        is_string($email_recibido) ? $email_recibido : '';

    header('Location: login-form.php');
    exit;
}

# Validación de credenciales contra la base de datos

# Establecer la conexión
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

# 1: Consulta preparada para buscar solamente por el login
$stmt = $pdo->prepare(
    "SELECT id_usuario, email, passwd,
            totp_secret, two_factor_enabled
     FROM usuario
     WHERE email = :email"
);

$stmt->execute([
    'email' => $email_recibido
]);

$registro_usuario = $stmt->fetch(PDO::FETCH_ASSOC);

# 2: Verificar que el usuario exista y la contraseña coincida
if ($registro_usuario !== false &&
    password_verify($password_recibido, $registro_usuario['passwd'])) {

    session_regenerate_id(true);

    // Eliminar cualquier autenticación anterior
    unset(
        $_SESSION['id_usuario'],
        $_SESSION['id_usuario_pendiente'],
        $_SESSION['totp_inicio'],
        $_SESSION['totp_intentos']
    );

    // Comprobar si el usuario tiene activado el 2FA
    if ($registro_usuario['two_factor_enabled']) {

        // Guardar temporalmente el identificador del usuario
        $_SESSION['id_usuario_pendiente'] =
            $registro_usuario['id_usuario'];

        $_SESSION['totp_inicio'] = time();
        $_SESSION['totp_intentos'] = 0;

        // Solicitar el segundo factor
        header('Location: ./totp-form.php');
        exit;
    }

    // Si no tiene activado el 2FA, permitir el acceso
    $_SESSION['id_usuario'] = $registro_usuario['id_usuario'];

    header('Location: ./dashboard.php');
    exit;
}

# Credenciales incorrectas
$_SESSION['error'] =
    'Las credenciales ingresadas son incorrectas';

$_SESSION['usr_email_previo'] = $email_recibido;

header('Location: login-form.php');
exit;
