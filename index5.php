
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Página de Ejemplo</title>
<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}


header {
    background: #262626;
    color: #fff;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header h1 {
    margin: 0;
    font-size: 1.5em;
}
nav a {
    color: #fff;
    margin-left: 20px;
    text-decoration: none;
    font-weight: bold;
}
nav a:hover {
    text-decoration: underline;
}

.contenido {
background: #d9d9d9;
padding: 30px;
max-width: 500px;
text-align: center;
box-shadow: 0 2px 5px rgba(0,0,0,0.2);
border-radius: 8px;

position: absolute;
top: 50%;
left: 50%;
transform: translate(-50%, -50%);
}

.contenido h2 {
    margin-top: 0;
}

.contenido h3 {
  margin: 3px 0;   /* antes estaba 0 0 6px */
  font-size: 1.1em; /* opcional: un poco más chico para suavizar */
}

</style>
</head>
<body>

<header>
<h1>Laboratorio 5</h1>
<nav>
    <a href="laboratorio5.php">Registro Estudiante</a>
</nav>
</header>

<div class="contenido">
<h2>CONSIGNA</h2>
<p>
    
Se desea implementar por medio de una aplicación web, un sistema de registro de
datos de un estudiante de bachillerato. <br>
<br>Importarán los datos: nombre completo, cedula de identidad, localidad, dirección,
teléfono, email. El sistema permitirá cargar todos estos datos además de las 10
calificaciones obtenidas por el mismo en las asignaturas que cursa. Es de importancia
que el sistema pueda procesar toda esta información además de calcular el promedio
general del estudiante, lo cual será resultante de sus calificaciones, así como conocer
la situación académica en la que el mismo queda: <br>
    <br>Calif. 1 - 3 
    <br>Examen Febrero, Calif. 4 - 7
    <br>Examen Reglamentado, Calif. 8 - 12 Exonerado. <br>
<br>El sistema deberá imprimir la ficha del estudiante resultante de estos estos datos más
los cálculos descritos y la leyenda correspondiente solicitada de acuerdo a los
resultados obtenidos..<br>
</div>

  <?php
  require "footer.php";  
  ?>

</body>
</html>
