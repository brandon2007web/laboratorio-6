<?php
$resultado = "";
$error = "";

if (isset($_POST['enviar'])) {
    $operacion = $_POST['operacion'];

    if ($operacion === "cuadratica") {
        $a = (float)$_POST['a'];
        $b = (float)$_POST['b'];
        $c = (float)$_POST['c'];

        $discriminante = $b*$b - 4*$a*$c;

        if ($discriminante > 0) {
            $x1 = (-$b + sqrt($discriminante)) / (2*$a);
            $x2 = (-$b - sqrt($discriminante)) / (2*$a);
            $resultado = "Raíces reales: x1 = $x1, x2 = $x2";
        } elseif ($discriminante == 0) {
            $x = -$b / (2*$a);
            $resultado = "Raíz única: x = $x";
        } else {
            $resultado = "No hay raíces reales.";
        }

    } elseif ($operacion === "raiz") {
        $num = (float)$_POST['number'];
        if ($num >= 0) {
            $resultado = "La raíz cuadrada de $num es: " . sqrt($num);
        } else {
            $error = "No se puede calcular la raíz cuadrada de un número negativo.";
        }

    } elseif ($operacion === "potencia") {
        $base = (float)$_POST['base'];
        $exponente = (float)$_POST['exponente'];
        $resultado = "$base elevado a la $exponente es: " . pow($base, $exponente);

    } else {
        $error = "Debes seleccionar una operación válida.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Calculadora Matemática</title>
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
    <h2>Calculadora Matemática</h2>
    <form method="post">
      <label for="operacion">Seleccione operación:</label>
      <select id="operacion" name="operacion" required onchange="mostrarCampos()">
        <option value="">--Elige una opción--</option>
        <option value="cuadratica">Ecuación cuadrática (Bhaskara)</option>
        <option value="raiz">Raíz cuadrada</option>
        <option value="potencia">Potencia</option>
      </select>

      <div id="campos"></div>
      <input type="submit" value="Calcular" name="enviar">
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
      const operacion = document.getElementById("operacion").value;
      const campos = document.getElementById("campos");
      campos.innerHTML = "";

      if (operacion === "cuadratica") {
        campos.innerHTML = 
          "<label>Coeficiente a:</label><input type='number' name='a' required>" +
          "<label>Coeficiente b:</label><input type='number' name='b' required>" +
          "<label>Coeficiente c:</label><input type='number' name='c' required>";
      } else if (operacion === "raiz") {
        campos.innerHTML = 
          "<label>Número:</label><input type='number' name='number' required>";
      } else if (operacion === "potencia") {
        campos.innerHTML = 
          "<label>Base:</label><input type='number' name='base' required>" +
          "<label>Exponente:</label><input type='number' name='exponente' required>";
      }
    }
  </script>
</body>
</html>
