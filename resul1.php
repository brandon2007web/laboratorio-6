<?php
$resultado = "";
$base_texto = "";

if (isset($_POST['envio'])) {
    $numero = $_POST['numero']; // número ingresado en decimal
    $base = $_POST['base']; // 2, 8, 16

    if ($base == '2') {
        $resultado = base_convert($numero, 10, 2);
        $base_texto = "Binario";
    } elseif ($base == '8') {
        $resultado = base_convert($numero, 10, 8);
        $base_texto = "Octal";
    } elseif ($base == '16') {
        $resultado = strtoupper(base_convert($numero, 10, 16));
        $base_texto = "Hexadecimal";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Convertidor de Bases</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }
    .container {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      width: 320px;
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }
    input, select {
      padding: 8px;
      font-size: 1em;
      border: 1px solid #ccc;
      border-radius: 5px;
      width: 100%;
      box-sizing: border-box;
    }
    input[type="submit"] {
      background: #007bff;
      color: #fff;
      border: none;
      cursor: pointer;
      padding: 10px;
      border-radius: 5px;
      font-size: 1em;
    }
    input[type="submit"]:hover {
      background: #0056b3;
    }
    .resultado {
      margin-top: 20px;
      padding: 15px;
      background: #e9f5ff;
      border-left: 5px solid #007bff;
      border-radius: 5px;
    }
    .resultado p {
      margin: 6px 0;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Convertidor de Bases</h2>
    <form method="post">
      <label for="numero">Número decimal:</label>
      <input type="number" name="numero" id="numero" required>

      <label for="base">Convertir a:</label>
      <select name="base" id="base" required>
        <option value="">--Elige una opción--</option>
        <option value="2">Binario</option>
        <option value="8">Octal</option>
        <option value="16">Hexadecimal</option>
      </select>

      <input type="submit" value="Convertir" name="envio">
    </form>

    <?php if ($resultado != ""): ?>
      <div class="resultado">
        <p><strong>Número original:</strong> <?= htmlspecialchars($numero) ?></p>
        <p><strong>Convertido a <?= $base_texto ?>:</strong> <?= $resultado ?></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
