<?php

//arreglo de planetas
$planetas = [
    [
        'nombre' => 'Mercurio',
        'descripcion' => 'Es el planeta más cercano al Sol y el más pequeño del sistema solar.'
    ],
    [
        'nombre' => 'Venus',
        'descripcion' => 'Es similar a la Tierra en tamaño, pero tiene una atmósfera muy densa y temperaturas elevadas.'
    ],
    [
        'nombre' => 'Tierra',
        'descripcion' => 'Es el tercer planeta desde el Sol y el único conocido con vida. Tiene agua líquida en su superficie.'
    ],
    [
        'nombre' => 'Marte',
        'descripcion' => 'Es conocido como el planeta rojo debido al óxido de hierro presente en su superficie.'
    ],
    [
        'nombre' => 'Júpiter',
        'descripcion' => 'Es el planeta más grande del sistema solar y está compuesto principalmente por gases.'
    ],
    [
        'nombre' => 'Saturno',
        'descripcion' => 'Es conocido por su sistema de anillos compuestos principalmente por hielo y roca.'
    ],
    [
        'nombre' => 'Urano',
        'descripcion' => 'Es un gigante helado que se caracteriza por la gran inclinación de su eje de rotación.'
    ],
    [
        'nombre' => 'Neptuno',
        'descripcion' => 'Es el planeta más alejado del Sol y se caracteriza por sus fuertes vientos.'
    ]
];

$planetaElegido = $_GET['planeta'] ?? null; //recepción del parámetro get

//validación de entrada
$esValido = is_string($planetaElegido) //comprueba que el parámetro sea una cadena
    && array_key_exists($planetaElegido, $planetas);  //comprueba que el indice exista dentro del arreglo

if ($esValido) { //si es válido, obtener la info del planeta
    $nombre = $planetas[$planetaElegido]['nombre'];
    $descripcion = $planetas[$planetaElegido]['descripcion'];
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Los planetas</title>
</head>
<body>

    <h1>Planetas</h1>

    <?php if ($esValido): ?>

        <h2><?php echo $nombre; ?></h2>
        <p><?php echo $descripcion; ?></p>

    <?php else: ?>

        <p>Indique un número válido de planeta (0 al 7)
        para conocer su descripción.</p>

    <?php endif; ?>

</body>
</html>