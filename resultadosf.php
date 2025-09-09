<?php
if (($_POST['enviar'])) {
    $figura = $_POST['figura'];
    $area = 0;

    switch ($figura) {
        case "rectangulo":
            $base = (float)$_POST['base'];
            $altura = (float)$_POST['altura'];
            $area = $base * $altura;
            break;

        case "cuadrado":
            $lado = (float)$_POST['lado'];
            $area = $lado * $lado;
            break;

        case "triangulo":
            $base = (float)$_POST['base'];
            $altura = (float)$_POST['altura'];
            $area = ($base * $altura) / 2;
            break;

        case "circulo":
            $radio = (float)$_POST['radio'];
            $area = pi() * pow($radio, 2);
            break;
    }

    echo "<h2>Resultado</h2>";
    echo "<p>La figura seleccionada fue: <b>$figura</b></p>";
    echo "<p>El área es: <b>" . round($area, 2) . "</b></p>";
}
?>
