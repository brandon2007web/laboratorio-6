<?php
// Procesar formulario si se envió
$resultados = [];
$error = "";

if (isset($_POST['envio'])) {
    $num1 = (int)$_POST['numero1'];
    $num2 = (int)$_POST['numero2'];

    $resultados[] = "La suma es: " . ($num1 + $num2);
    $resultados[] = "La resta es: " . ($num1 - $num2);
    $resultados[] = "La multiplicación es: " . ($num1 * $num2);

    if ($num2 != 0) {
        $resultados[] = "La división es: " . ($num1 / $num2);
    } else {
        $error = "No se puede dividir entre 0";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calculadora en PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
            text-align: center;
        }
        .container {
            max-width: 500px;
            background: white;
            margin: 40px auto;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 6px 0 12px;
            border: 1px solid #d9d9d9;
            border-radius: 6px;
            font-size: 16px;
        }
        button {
            background: #262626;
            color: #fff;
            border: none;
            padding: 10px;
            border-radius: 6px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background: #444;
        }
        .resultado {
            margin: 10px 0;
            padding: 12px;
            background: #e8f0fe;
            border-left: 5px solid #262626;
            border-radius: 6px;
            color: #202124;
            text-align: left;
        }
        .error {
            margin: 10px 0;
            padding: 12px;
            background: #fdecea;
            border-left: 5px solid #f44336;
            border-radius: 6px;
            color: #b71c1c;
            text-align: left;
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Calculadora</h1>
    <form method="POST">
        <input type="number" name="numero1" placeholder="Primer número" required>
        <input type="number" name="numero2" placeholder="Segundo número" required>
        <button type="submit" name="envio">Calcular</button>
    </form>

    <?php if (!empty($resultados)) : ?>
        <?php foreach ($resultados as $res) : ?>
            <div class="resultado"><?= $res ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($error)) : ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
</div>

<?php
  require "footer.php";  
  ?>

</body>
</html>
