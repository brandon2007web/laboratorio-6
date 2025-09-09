<?php
require "conexion.php";

class Estudiante {
    public $nombre, $cedula, $localidad, $direccion, $telefono, $email, $notas;

    function __construct($n, $c, $l, $d, $t, $e, $notas) {
        $this->nombre = $n;
        $this->cedula = $c;
        $this->localidad = $l;
        $this->direccion = $d;
        $this->telefono = $t;
        $this->email = $e;
        $this->notas = $notas;
    }

    function promedio() {
        return round(array_sum($this->notas) / count($this->notas), 2);
    }

    function situacion() {
        $p = $this->promedio();
        if ($p <= 3) return "Examen Febrero";
        elseif ($p <= 7) return "Examen Reglamentado";
        else return "Exonerado";
    }

    function imprimirFicha() {
        echo "<div class='ficha'>";
        echo "<h2>Ficha del estudiante</h2>";
        echo "Nombre: $this->nombre <br>";
        echo "Cédula: $this->cedula <br>";
        echo "Localidad: $this->localidad <br>";
        echo "Dirección: $this->direccion <br>";
        echo "Teléfono: $this->telefono <br>";
        echo "Email: $this->email <br><br>";
        echo "Notas: " . implode(", ", $this->notas) . "<br>";
        echo "Promedio: " . $this->promedio() . "<br>";
        echo "Situación: " . $this->situacion() . "<br>";
        echo "</div>";
    }
}

// Procesar formulario
if ($_POST) {
    $notas = [];
    for ($i=1; $i<=10; $i++) {
        $notas[] = (float)$_POST["nota$i"];
    }

    $est = new Estudiante(
        $_POST['nombre'],
        $_POST['cedula'],
        $_POST['localidad'],
        $_POST['direccion'],
        $_POST['telefono'],
        $_POST['email'],
        $notas
    );

    // Preparar datos para guardar
    $jsonNotas = json_encode($notas);
    $promedio = $est->promedio();
    $situacion = $est->situacion();

    $sql = "INSERT INTO estudiantes 
            (nombre, cedula, localidad, direccion, telefono, email, notas, promedio, situacion) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "ssssssssd", 
        $est->nombre,
        $est->cedula,
        $est->localidad,
        $est->direccion,
        $est->telefono,
        $est->email,
        $jsonNotas,
        $promedio,
        $situacion
    );

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ Estudiante guardado en la base de datos</p>";
    } else {
        echo "<p style='color:red;'>❌ Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro Estudiante</title>
<style>
    body { font-family: Arial, sans-serif; background: #f0f2f5; padding: 20px; }
    .contenedor { display: flex; gap: 20px; }
    .recuadro { background: #fff; padding: 15px; border: 1px solid #ccc; border-radius: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex: 1; }
    .recuadro h2 { margin-top: 0; font-size: 18px; color: #333; }
    .ficha { margin-top: 20px; background: #e9f5ff; padding: 15px; border-radius: 10px; border: 1px solid #8cc0de; }
    input[type="text"], input[type="email"], input[type="number"] { width: 90%; padding: 6px; margin: 5px 0; border: 1px solid #aaa; border-radius: 5px; }
    input[type="submit"] { margin-top: 10px; padding: 8px 15px; border: none; background: #4CAF50; color: white; border-radius: 5px; cursor: pointer; }
    input[type="submit"]:hover { background: #45a049; }
</style>
</head>
<body>
<h1>Registro de Estudiante</h1>

<form method="post">
<div class="contenedor">
    <!-- Recuadro datos personales -->
    <div class="recuadro">
        <h2>Datos Personales</h2>
        Nombre completo: <br><input type="text" name="nombre" required><br>
        Cédula: <br><input type="text" name="cedula" required><br>
        Localidad: <br><input type="text" name="localidad" required><br>
        Dirección: <br><input type="text" name="direccion" required><br>
        Teléfono: <br><input type="text" name="telefono" required><br>
        Email: <br><input type="email" name="email" required><br>
    </div>

    <!-- Recuadro calificaciones -->
    <div class="recuadro">
        <h2>Calificaciones</h2>
        <?php 
        for ($i=1; $i<=10; $i++) {
            echo "Nota $i: <input type='number' name='nota$i' min='1' max='12' required><br>";
        }
        ?>
    </div>
</div>

<br>
<input type="submit" value="Registrar">
</form>

<?php
if (isset($est)) {
    $est->imprimirFicha();
}
?>
</body>
</html>
