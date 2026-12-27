<?php

session_start();

// Recuperar el token recibido mediante GET.
$token = $_GET['token'] ?? '';

// Validar el formato del token.
if (!is_string($token) ||
    !preg_match('/\A[a-f0-9]{64}\z/', $token)) {

    exit('El token proporcionado es inválido');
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

    // Buscar un token válido, vigente y no utilizado.
    $stmt = $pdo->prepare(
        "SELECT id_token, id_usuario
         FROM token_restablecimiento
         WHERE token_hash = :token_hash
         AND utilizado = FALSE
         AND expires_at > CURRENT_TIMESTAMP"
    );

    $stmt->execute([
        'token_hash' => $token_hash
    ]);

    $registro = $stmt->fetch();

    // Verificar que el token exista.
    if ($registro === false) {
        exit('El token proporcionado es inválido');
    }

} catch (PDOException $ex) {

    error_log('Error al validar el token de restablecimiento.');

    exit('No fue posible procesar la solicitud.');
}

// Recuperar posibles errores del formulario.
$error = $_SESSION['reset_error'] ?? '';
unset($_SESSION['reset_error']);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="referrer" content="no-referrer">
    <title>Nueva contraseña</title>
</head>
<body>

    <h1>Restablecer contraseña</h1>

    <p>Ingresa tu nueva contraseña.</p>

    <?php if ($error !== ''): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form action="actualizar-password.php" method="POST">

        <input type="hidden"
               name="token"
               value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

        <p>
            <label for="password">Nueva contraseña:</label>
            <br>
            <input type="password"
                   id="password"
                   name="password"
                   minlength="12"
                   autocomplete="new-password"
                   required>
        </p>

        <p>
            <label for="confirmacion">Confirmar contraseña:</label>
            <br>
            <input type="password"
                   id="confirmacion"
                   name="confirmacion"
                   minlength="12"
                   autocomplete="new-password"
                   required>
        </p>

        <button type="submit">Restablecer contraseña</button>

    </form>

    <p>La contraseña debe contener al menos 12 caracteres.</p>

</body>
</html>