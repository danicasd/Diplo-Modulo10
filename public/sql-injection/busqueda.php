<?php
$id_usuario = 1;

$dsn = 'pgsql:host=postgres-18;port=5432;dbname=notas';

$pdo = new PDO($dsn, 'postgres', 'Password123.', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$registros = [];

try {

    if (isset($_GET['q']) && is_string($_GET['q'])) {

        $q = $_GET['q'];

        // Preparar la consulta con parámetros
        $sql = "SELECT * FROM nota
                WHERE id_usuario = :id_usuario
                AND contenido LIKE :contenido";

        $stmt = $pdo->prepare($sql);

        // Vincular los parámetros
        $stmt->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->bindValue(':contenido', '%' . $q . '%', PDO::PARAM_STR);

        // Ejecutar la consulta
        $stmt->execute();

    } else {

        // Consultar todas las notas del usuario
        $sql = "SELECT * FROM nota
                WHERE id_usuario = :id_usuario";

        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);

        $stmt->execute();
    }

    // Recuperar los resultados
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $ex) {

    echo 'Ocurrió un error al realizar la consulta';
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador</title>
</head>
<body>
    <h1>Notas</h1>

    <form method="get" action="./busqueda.php">
        <input type="text" name="q" size="40">
        <button>Buscar</button>
    </form>
    <br>
    <?php if (isset($q)): ?>
        Buscado: <?php echo htmlspecialchars($q); ?>
    <?php endif; ?>       
    <br>
    <?php if (isset($registros) && empty($registros)): ?>
        No hay resultados que coincidan con la palabra buscada
    <?php endif; ?>

    <?php if (!empty($registros)): ?>
        <table border="1" cellpadding="10" cellspacing="0">
            <tr>
                <td>Usuario</td>
                <td>Contenido</td>
                <td>Fecha de creación</td>
                <td>Fecha de actualización</td>
            </tr>
            <?php foreach($registros as $r): ?>
            <tr>
                <td><?php echo htmlspecialchars((string) $r['id_usuario']); ?></td>

                <td><?php echo htmlspecialchars($r['contenido']); ?></td>

                <td><?php echo htmlspecialchars($r['created_at'] ?? ''); ?></td>

                <td><?php echo htmlspecialchars($r['updated_at'] ?? ''); ?></td>
            </tr>  
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    <br>   
    <?php if (isset($q)): ?>
        <a href="./busqueda.php">[Reset]</a>
    <?php endif; ?>       
</body>
</html>