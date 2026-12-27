<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use PragmaRX\Google2FA\Google2FA;

session_name('LOGINV3SESSID');
session_start();

# 1) Verificar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: totp-form.php');
    exit;
}

# 2) Verificar que exista una autenticación pendiente
if (!isset($_SESSION['id_usuario_pendiente'])) {
    header('Location: login-form.php');
    exit;
}

# 3) Verificar el tiempo y los intentos disponibles
if (time() - ($_SESSION['totp_inicio'] ?? 0) > 300 ||
    ($_SESSION['totp_intentos'] ?? 0) >= 5) {

    unset(
        $_SESSION['id_usuario_pendiente'],
        $_SESSION['totp_inicio'],
        $_SESSION['totp_intentos']
    );

    $_SESSION['error'] =
        'Verificación finalizada. Inicia sesión nuevamente.';

    header('Location: login-form.php');
    exit;
}

# 4) Recibir y validar el código TOTP
$codigo = $_POST['codigo'] ?? '';

$_SESSION['totp_intentos'] =
    ($_SESSION['totp_intentos'] ?? 0) + 1;

if (!is_string($codigo) ||
    !preg_match('/\A[0-9]{6}\z/', $codigo)) {

    $_SESSION['error_totp'] =
        'Ingresa un código válido de seis dígitos.';

    header('Location: totp-form.php');
    exit;
}

# 5) Establecer la conexión a PostgreSQL
$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

# 6) Recuperar el secreto TOTP del usuario
$stmt = $pdo->prepare(
    "SELECT id_usuario, totp_secret, two_factor_enabled
     FROM usuario
     WHERE id_usuario = :id_usuario"
);

$stmt->execute([
    'id_usuario' => $_SESSION['id_usuario_pendiente']
]);

$registro_usuario = $stmt->fetch();

# 7) Verificar que el usuario tenga habilitado el 2FA
if ($registro_usuario === false ||
    !$registro_usuario['two_factor_enabled'] ||
    empty($registro_usuario['totp_secret'])) {

    unset(
        $_SESSION['id_usuario_pendiente'],
        $_SESSION['totp_inicio'],
        $_SESSION['totp_intentos']
    );

    $_SESSION['error'] =
        'No fue posible verificar la autenticación.';

    header('Location: login-form.php');
    exit;
}

# 8) Verificar el código TOTP
$google2fa = new Google2FA();

$codigo_valido = $google2fa->verifyKey(
    $registro_usuario['totp_secret'],
    $codigo,
    1
);

# 9) Si el código es correcto, completar la autenticación
if ($codigo_valido) {

    session_regenerate_id(true);

    $_SESSION['id_usuario'] =
        $registro_usuario['id_usuario'];

    $_SESSION['ultima_actividad'] = time();

    unset(
        $_SESSION['id_usuario_pendiente'],
        $_SESSION['totp_inicio'],
        $_SESSION['totp_intentos'],
        $_SESSION['error_totp']
    );

    header('Location: dashboard.php');
    exit;
}

# 10) Código incorrecto
$_SESSION['error_totp'] =
    'El código de verificación es incorrecto o ha expirado.';

header('Location: totp-form.php');
exit;