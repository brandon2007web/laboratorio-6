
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
<h1>Laboratorio 3</h1>
<nav>
    <a href="laboratorio3.php">Conversor</a>
    
</nav>
</header>

<div class="contenido">
<h2>CONSIGNA</h2>
<p>
    
    <h3> Parte 1</h3> <br>

Se desea implementar por medio de una aplicación web, un sistema de conversiones
entre las distintas bases numéricas: decimal, octal, binario y hexadecimal. Es decir, se
pretende tener un programa web que permita el ingreso de valores numéricos en
cualquier base y permita realizar las conversiones en el momento. <br>
   <h3> Parte 2</h3> <br>
En paralelo y dentro de la misma app, se desea implementar un sistema de calculadora
con los cálculos sencillos de suma, resta, multiplicación y división entre las distintas
bases numéricas y poder conocer los resultados expresados en todas las bases.
</div>

  <?php
  require "footer.php";  
  ?>

</body>
</html>
