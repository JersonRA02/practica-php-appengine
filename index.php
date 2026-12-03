<?php
// Función para verificar si un número es perfecto
function esPerfecto($numero) {
    if ($numero < 2) {
        return false;
    }
$suma = 1;

    for ($i = 2; $i * $i <= $numero; $i++) {
        if ($numero % $i == 0) {
            $suma += $i;

            $otro = intdiv($numero, $i);

            if ($otro != $i) {
                $suma += $otro;
            }
        }
    }
 
return $suma == $numero;
}

// Buscar los primeros 5 números perfectos
$perfectos = [];
$numero = 2;

while (count($perfectos) < 5) {
    if (esPerfecto($numero)) {
        $perfectos[] = $numero;
    }
    $numero++;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Números Perfectos - PHP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #d9f0d0;
            text-align: center;
            padding: 40px 15px;
        }

        .caja {
            background: white;
            padding: 30px;
            border-radius: 15px;
            max-width: 500px;
            margin: auto;
        }

        h1 { color: #218c4a; }

        li {
            font-size: 22px;
            padding: 8px;
            list-style: none;
        }
    </style>
</head>

<body>
    <div class="caja">
        <h1>Los 5 primeros números perfectos</h1>

        <p>Un número perfecto es igual a la suma
        de sus divisores propios positivos.</p>

        <h2>Resultados:</h2>

        <?php foreach ($perfectos as $perfecto): ?>
            <li><?= $perfecto ?></li>
        <?php endforeach; ?>
    </div>
</body>
</html>
