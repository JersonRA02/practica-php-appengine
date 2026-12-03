
<?php
$radio = "";
$area = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $radio = $_POST["radio"] ?? "";

    if (is_numeric($radio) && $radio > 0) {
        $area = pi() * pow($radio, 2);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Área de un círculo</title>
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
            max-width: 450px;
            margin: auto;
        }
        input, button {
            padding: 12px;
            margin: 10px;
            font-size: 16px;
        }
        button {
            background: #218c4a;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="caja">
        <h1>Área de un círculo</h1>
        <p>Ingresa el radio del círculo:</p>

        <form method="POST">
            <input type="number" name="radio"
                   step="any" min="0.000001" required
                   placeholder="Ejemplo: 5">
            <button type="submit">Calcular</button>
        </form>

        <?php if ($area !== null): ?>
            <h2>Resultado:</h2>
            <p>Radio: <?= htmlspecialchars((string)$radio, ENT_QUOTES, 'UTF-8') ?></p>
            <h2>Área: <?= round($area, 2) ?> unidades²</h2>
        <?php endif; ?>
    </div>
</body>
</html>
