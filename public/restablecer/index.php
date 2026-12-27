<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer contraseña</title>
</head>
<body>

    <h1>Restablecer contraseña</h1>

    <p>Ingresa el correo electrónico asociado a tu cuenta.</p>

    <form action="solicitar.php" method="POST">

        <p>
            <label for="email">Correo electrónico:</label>
            <br>
            <input type="email"
                   id="email"
                   name="email"
                   maxlength="200"
                   required>
        </p>

        <button type="submit">Restablecer</button>

    </form>

    <p>
        <a href="../login-v4/login-form.php">
            Regresar al inicio de sesión
        </a>
    </p>

</body>
</html>