<?php
$resultado = "";

function calcularDigitoVerificador($numero) {
    // Multiplicadores oficiales para cédulas uruguayas
    $multiplicadores = [2, 9, 8, 7, 6, 3, 4]; // de derecha a izquierda
    $numero = str_pad($numero, 7, "0", STR_PAD_LEFT); // Asegurarse de que tenga 7 dígitos
    $suma = 0;
    $len = strlen($numero);
    for ($i = 0; $i < $len; $i++) {
        $digito = (int)$numero[$len - 1 - $i]; // de derecha a izquierda
        $suma += $digito * $multiplicadores[$i];
    }
    $mod = $suma % 10;
    $digito_verificador = ($mod == 0) ? 0 : 10 - $mod;
    return $digito_verificador;
}

if (isset($_POST['numero_tabla'])) {
    $numero = $_POST['numero_tabla'];
    $digito_verificador = calcularDigitoVerificador($numero);
    $resultado = "Dígito verificador: $digito_verificador";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobador de CI</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f0f8ff, #dbefff);
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 40px 0;
        }
        .container {
            background: #fff;
            padding: 25px 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 350px;
            text-align: center;
            margin-bottom: 20px;
        }
        h1 {
            color: #003366;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            text-align: left;
            font-weight: bold;
            color: #444;
        }
        input[type="number"] {
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            padding: 10px;
            font-size: 1em;
            background: #003366;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #001f4d;
        }
        .resultado {
            margin-top: 20px;
            padding: 15px;
            background: #e6f0ff;
            border-left: 5px solid #003366;
            border-radius: 8px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>COMPROBAR CI</h1>
        <form method="post">
            <label>Ingrese un número:</label>
            <input type="number" name="numero_tabla" min="111111" max="9999999" required>
            <button type="submit">Mostrar código</button>
        </form>

        <?php if ($resultado != ""): ?>
            <div class="resultado">
                <p><strong>Número ingresado:</strong> <?= htmlspecialchars($numero) ?></p>
                <p><?= $resultado ?></p>
            </div>
        <?php endif; ?>
    </div>

    <?php
      require "footer.php";
    ?>
</body>
</html>
