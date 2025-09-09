<?php
$resultado = "";
$error = "";

if (isset($_POST['enviar'])) {
    $figura = $_POST['figura'];

    switch ($figura) {
        case "rectangulo":
            $base = (float)$_POST['base'];
            $altura = (float)$_POST['altura'];
            $resultado = "El área del rectángulo es: " . ($base * $altura);
            break;

        case "cuadrado":
            $lado = (float)$_POST['lado'];
            $resultado = "El área del cuadrado es: " . ($lado * $lado);
            break;

        case "triangulo":
            $base = (float)$_POST['base'];
            $altura = (float)$_POST['altura'];
            $resultado = "El área del triángulo es: " . (($base * $altura) / 2);
            break;

        case "circulo":
            $radio = (float)$_POST['radio'];
            $resultado = "El área del círculo es: " . (pi() * pow($radio, 2));
            break;

        default:
            $error = "Debes seleccionar una figura válida.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Calculadora de Áreas</title>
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
    form {
      display: flex;
      flex-direction: column;
      gap: 10px;
      margin-top: 10px;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      text-align: left;
    }
    input, select {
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
    <h1>Calculadora de Áreas</h1>
    <form method="post">
      <label for="figura">Seleccione una figura:</label>
      <select id="figura" name="figura" required onchange="mostrarCampos()">
        <option value="">--Elige una opción--</option>
        <option value="rectangulo">Rectángulo</option>
        <option value="cuadrado">Cuadrado</option>
        <option value="triangulo">Triángulo</option>
        <option value="circulo">Círculo</option>
      </select>

      <div id="campos"></div>
      <input type="submit" value="Calcular Área" name="enviar">
    </form>

    <?php if ($resultado): ?>
      <div class="resultado"><?= $resultado ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
  </div>

  <script>
    function mostrarCampos() {
      const figura = document.getElementById("figura").value;
      const campos = document.getElementById("campos");
      campos.innerHTML = "";

      if (figura === "rectangulo") {
        campos.innerHTML = "<label>Base:</label><input type='number' name='base' min='1' required>" +
                           "<label>Altura:</label><input type='number' name='altura' min='1' required>";
      } else if (figura === "cuadrado") {
        campos.innerHTML = "<label>Lado:</label><input type='number' name='lado' min='1' required>";
      } else if (figura === "triangulo") {
        campos.innerHTML = "<label>Base:</label><input type='number' name='base' min='1' required>" +
                           "<label>Altura:</label><input type='number' name='altura' min='1' required>";
      } else if (figura === "circulo") {
        campos.innerHTML = "<label>Radio:</label><input type='number' name='radio' min='1' required>";
      }
    }
  </script>
</body>
</html>
