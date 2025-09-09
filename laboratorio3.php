<?php
$resultado = "";
$base_texto = "";

if (isset($_POST['envio'])) {
    $numero = $_POST['numero']; // número ingresado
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
  <title>Conversor de Bases</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fff ;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
    }

    .container {
      background: #d9d9d9;
      padding: 25px 30px;
      border-radius: 15px;
      max-width: 350px;
      width: 100%;
      text-align: center;
      animation: fadeIn 0.8s ease-in-out;
    }

    h1 {
      font-size: 1.5em;
      margin-bottom: 15px;
      color: #333;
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

    input, select {
      padding: 10px;
      font-size: 1em;
      border: 1px solid #262626;
      border-radius: 8px;
      outline: none;
      transition: 0.3s;
      width: 100%;
      box-sizing: border-box;
    }

    input[type="submit"] {
      background:  #ccc;
      color: #fff;
      border: none;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    input[type="submit"]:hover {
      transform: scale(1.05);
    }

    .resultado {
      margin-top: 20px;
      padding: 15px;
      background: #e9f5ff;
      border-left: 5px solid #262626;
      border-radius: 8px;
      text-align: left;
    }

    .resultado p {
      margin: 6px 0;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Conversor de Bases</h1>
    <form method="post">
      <label for="numero">Número:</label>
      <input type="text" id="numero" name="numero" required>

      <label for="base">Base a convertir:</label>
      <select id="base" name="base" required>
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

  <?php require "footer.php"; ?>
</body>
</html>
