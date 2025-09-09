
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
<h1>Laboratorio 2</h1>
<nav>
    <a href="tablas.php">Tablas</a>
    <a href="factorial.php">Factorial</a>
    <a href="probabilidad.php">Probabilidad</a>
    
</nav>
</header>

<div class="contenido">
<h2>CONSIGNA</h2>
<p>
    
    <h3> Parte 1</h3> <br>
 Se desea implementar por medio de una aplicación web, un sistema que permita
 conocer las tablas de multiplicar de un numero elegido por el usuario. Del 1 al 10. <br>
 <h3>Parte 2</h3> <br>
 En paralelo y dentro de la misma app, se desea contar con una sección donde el
 usuario pueda conocer la probabilidad de sacar el 5 de ORO. <br>
 Para ganar el jugador: elige 5 números entre el 01 y el 48. El Pozo de Oro es ganado si
 se aciertan cada uno de los 5 números que salieron. <br>
 <h3>Parte 3</h3> <br>
 Además la app, debe contar con cálculo de factoriales de de números del tipo n!
</p>
</div>

  <?php
  require "footer.php";  
  ?>
</body>
</html>
