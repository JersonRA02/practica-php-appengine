<?php
$numero = filter_input(INPUT_GET, 'numero', FILTER_VALIDATE_INT);
if ($numero === false || $numero === null || $numero < 1 || $numero > 100) {
    $numero = 5;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Práctica PHP - Tabla de multiplicar</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef5e7; color: #183122; margin: 0; padding: 32px 16px; }
        main { max-width: 580px; margin: auto; background: white; padding: 28px; border-radius: 14px; box-shadow: 0 5px 22px #0001; }
        h1 { margin-top: 0; } form { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        input { width: 90px; padding: 9px; } button { padding: 10px 16px; background: #276744; color: white; border: 0; border-radius: 6px; cursor: pointer; }
        li { padding: 5px 0; }
    </style>
</head>
<body>
<main>
    <h1>Tabla de multiplicar</h1>
    <p>Ejercicio básico de PHP para Google App Engine.</p>
    <form method="get">
        <label for="numero">Número (1 al 100):</label>
        <input id="numero" type="number" name="numero" min="1" max="100" required value="<?= $numero ?>">
        <button type="submit">Calcular</button>
    </form>
    <h2>Tabla del <?= $numero ?></h2>
    <ol>
        <?php for ($i = 1; $i <= 10; $i++): ?>
            <li><?= $numero ?> × <?= $i ?> = <?= $numero * $i ?></li>
        <?php endfor; ?>
    </ol>
</main>
</body>
</html>
