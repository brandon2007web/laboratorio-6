<?php
if (($_POST['enviar'])) {
    $operacion = $_POST['operacion'];

    echo "<h2>Resultado</h2>";

    switch ($operacion) {
        case "cuadratica":
            $a = (float)$_POST['a'];
            $b = (float)$_POST['b'];
            $c = (float)$_POST['c'];

            $discriminante = pow($b, 2) - 4 * $a * $c;

            if ($a == 0) {
                echo "<p>No es una ecuación cuadrática (a no puede ser 0).</p>";
            } elseif ($discriminante < 0) {
                echo "<p>No tiene soluciones reales.</p>";
            } else {
                $x1 = (-$b + sqrt($discriminante)) / (2 * $a);
                $x2 = (-$b - sqrt($discriminante)) / (2 * $a);
                echo "<p>Solución 1: <b>" . round($x1, 2) . "</b></p>";
                echo "<p>Solución 2: <b>" . round($x2, 2) . "</b></p>";
            }
            break;

        case "raiz":
            $numero = (float)$_POST['numero'];
            if ($numero < 0) {
                echo "<p>No se puede calcular la raíz cuadrada de un número negativo (en reales).</p>";
            } else {
                echo "<p>√" . $numero . " = <b>" . round(sqrt($numero), 2) . "</b></p>";
            }
            break;

        case "potencia":
            $base = (float)$_POST['base'];
            $exponente = (float)$_POST['exponente'];
            $resultado = pow($base, $exponente);
            echo "<p>" . $base . "<sup>" . $exponente . "</sup> = <b>" . $resultado . "</b></p>";
            break;

        default:
            echo "<p>Operación no válida.</p>";
    }
}
?>
