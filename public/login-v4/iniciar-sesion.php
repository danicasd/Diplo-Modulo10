<?php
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
    "SELECT id_usuario, email, passwd, session_version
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

    # 3: Verificar si el hash necesita actualizarse
    if (password_needs_rehash(
        $registro_usuario['passwd'],
        PASSWORD_DEFAULT
    )) {

        # Generar un nuevo hash
        $nuevo_hash = password_hash(
            $password_recibido,
            PASSWORD_DEFAULT
        );

        # Actualizar el hash en la base de datos
        $stmt_update = $pdo->prepare(
            "UPDATE usuario
             SET passwd = :passwd,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id_usuario = :id_usuario"
        );

        $stmt_update->execute([
            'passwd' => $nuevo_hash,
            'id_usuario' => $registro_usuario['id_usuario']
        ]);
    }

    session_regenerate_id(true);

    $_SESSION['id_usuario'] = $registro_usuario['id_usuario'];

    $_SESSION['session_version'] =
        (int) $registro_usuario['session_version'];

    $_SESSION['ultima_actividad'] = time();

    header('Location: ./dashboard.php');
    exit;
}

# Credenciales incorrectas
$_SESSION['error'] =
    'Las credenciales ingresadas son incorrectas';

$_SESSION['usr_email_previo'] = $email_recibido;

header('Location: login-form.php');
exit;
