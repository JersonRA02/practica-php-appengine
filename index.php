
<?php
// Verificar si un número es primo
function esPrimo($n) {
    if ($n < 2) return false;

    for ($i = 2; $i * $i <= $n; $i++) {
        if ($n % $i == 0) {
            return false;
        }
    }

    return true;
}

// Calcular los 5 primeros números perfectos
$perfectos = [];

for ($p = 2; count($perfectos) < 5; $p++) {
    $mersenne = (2 ** $p) - 1;

    if (esPrimo($mersenne)) {
        $perfecto = (2 ** ($p - 1)) * $mersenne;
        $perfectos[] = $perfecto;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">
    <title>Números Perfectos en PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #d9f0d0;
            text-align: center;
            padding: 40px 15px;
        }
        .caja {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
        }
        h1 { color: #218c4a; }
        li {
            list-style: none;
            font-size: 23px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h1>Los 5 primeros números perfectos</h1>
        <p>Calculados mediante PHP</p>

        <h2>Resultados:</h2>
        <ul>
            <?php foreach ($perfectos as $numero): ?>
                <li><?= $numero ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
