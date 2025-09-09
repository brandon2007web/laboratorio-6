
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
<h1>Laboratorio 4</h1>
<nav>
    <a href="index4.php">Cedula</a>
    
</nav>
</header>

<div class="contenido">
<h2>CONSIGNA</h2>
<p>
    
 <h3> Parte 1</h3> <br>
 Se desea implementar por medio de una aplicación web, un sistema comprobador de
 cedulas de identidad Uruguayas. Los números de las mismas no son meros números
 aleatorios sin sentido, sino que el digito verificador (último digito), resulta de una
 operación matemática entre los primeros 7 dígitos. <br>
 Se pretende en esta sección contar con un comprobador de dígitos verificadores dada
 una CI cualquiera. Es decir, el programa debe comprobar que una CI es válida o no. <br>
 <h3> Parte 2</h3> <br>
 En paralelo y dentro de la misma app, se desea implementar un sistema generador de
 dígitos verificadores. Dados los primeros 7 números de una CI el software debe
 informar cual es el digito correspondiente correcto.
</p>
</div>

  <?php
  require "footer.php";  
  ?>

</body>
</html>
