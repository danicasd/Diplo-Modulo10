<?php

use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../../vendor/autoload.php';

// Verificar que la solicitud sea POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Recuperar y validar el correo electrónico.
$email = filter_input(
    INPUT_POST,
    'email',
    FILTER_VALIDATE_EMAIL
);

if (!$email || strlen($email) > 200) {
    header('Location: index.php', true, 303);
    exit;
}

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

    // Buscar al usuario por su correo electrónico.
    $stmt = $pdo->prepare(
        "SELECT id_usuario, email
         FROM usuario
         WHERE email = :email"
    );

    $stmt->execute([
        'email' => $email
    ]);

    $usuario = $stmt->fetch();

    // Generar el token únicamente si el usuario existe.
    if ($usuario !== false) {

        $pdo->beginTransaction();

        // Bloquear el registro para evitar solicitudes simultáneas.
        $stmt = $pdo->prepare(
            "SELECT id_usuario FROM usuario
             WHERE id_usuario = :id_usuario
             FOR UPDATE"
        );

        $stmt->execute([
            'id_usuario' => $usuario['id_usuario']
        ]);

        // Invalidar los tokens anteriores del usuario.
        $stmt = $pdo->prepare(
            "UPDATE token_restablecimiento
             SET utilizado = TRUE
             WHERE id_usuario = :id_usuario
             AND utilizado = FALSE"
        );

        $stmt->execute([
            'id_usuario' => $usuario['id_usuario']
        ]);

        // Generar un token seguro.
        $token = bin2hex(random_bytes(32));

        // Generar el hash del token.
        $token_hash = hash('sha256', $token);

        // Guardar el hash con una vigencia de 15 minutos.
        $stmt = $pdo->prepare(
            "INSERT INTO token_restablecimiento
                (id_usuario, token_hash, expires_at)
             VALUES
                (:id_usuario, :token_hash,
                 CURRENT_TIMESTAMP + INTERVAL '15 minutes')"
        );

        $stmt->execute([
            'id_usuario' => $usuario['id_usuario'],
            'token_hash' => $token_hash
        ]);

        $pdo->commit();

        // Construir el enlace de recuperación.
        $enlace = 'http://localhost/public/restablecer/reset-password.php?token='
                  . $token;

        // Configurar el envío de correo electrónico.
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'mailpit';
        $mail->Port = 1025;
        $mail->SMTPAuth = false;
        $mail->SMTPAutoTLS = false;
        $mail->CharSet = 'UTF-8';

        // Configurar remitente y destinatario.
        $mail->setFrom('no-reply@example.com', 'Sistema de notas');
        $mail->addAddress($usuario['email']);

        // Configurar el contenido del mensaje.
        $mail->isHTML(false);

        $mail->Subject = 'Restablecimiento de contraseña';

        $mail->Body =
            "Has solicitado restablecer tu contraseña.\n\n" .
            "Ingresa al siguiente enlace:\n\n" .
            $enlace . "\n\n" .
            "El enlace tiene una vigencia de 15 minutos.\n\n" .
            "Si no solicitaste este cambio, ignora este mensaje.";

        // Enviar el correo electrónico.
        $mail->send();
    }

} catch (Exception $ex) {

    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Error al procesar la solicitud de restablecimiento.');
}

// Mostrar siempre el mismo mensaje de confirmación.
header('Location: solicitud-enviada.php', true, 303);
exit;