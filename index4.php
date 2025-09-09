<?php
$resultado = "";
$error = "";

function calcularDigitoVerificador($numero) {
    $multiplicadores = [2, 9, 8, 7, 6, 3, 4]; 
    $suma = 0;
    for ($i = 0; $i < 7; $i++) {
        $suma += intval($numero[$i]) * $multiplicadores[$i];
    }
    $resto = $suma % 10;
    return ($resto === 0) ? 0 : 10 - $resto;
}

if (isset($_POST['enviar'])) {
    $cedula7 = preg_replace('/\D/', '', $_POST["cedula7"]); // limpiar no numéricos

    if (strlen($cedula7) == 7) {
        $resultado = calcularDigitoVerificador($cedula7);
    } else {
        $error = "Debes ingresar exactamente 7 dígitos numéricos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dígito Verificador CI</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 0;
      text-align: center;
    }
    .container {
      max-width: 400px;
      background: white;
      margin: 40px auto;
      padding: 20px 30px;
      border-radius: 12px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    h2 {
      color: #333;
      margin-bottom: 20px;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      text-align: left;
    }
    input[type="text"] {
      padding: 8px;
      font-size: 1em;
      border: 1px solid #d9d9d9;
      border-radius: 6px;
      width: 100%;
      box-sizing: border-box;
    }
    input[type="submit"] {
      background: #262626;
      color: #fff;
      border: none;
      padding: 10px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1em;
      margin-top: 15px;
    }
    input[type="submit"]:hover {
      background: #444;
    }
    .resultado {
      margin-top: 20px;
      padding: 12px;
      background: #e8f0fe;
      border-left: 5px solid #262626;
      border-radius: 6px;
      color: #202124;
      text-align: left;
    }
    .error {
      margin-top: 20px;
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
    <h2>Calcular Dígito Verificador</h2>
    <form method="post">
      <label for="cedula7">Ingresa los primeros 7 dígitos:</label>
      <input type="text" id="cedula7" name="cedula7" maxlength="7" required>
      <input type="submit" value="Calcular" name="enviar">
    </form>

    <?php if ($resultado !== ""): ?>
      <div class="resultado">Dígito verificador: <?= htmlspecialchars($resultado) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
