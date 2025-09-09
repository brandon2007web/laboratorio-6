<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Página principal</title>
  <style>
 html, body {
  height: 100%;
  margin: 0;
  font-family: Arial, sans-serif;
  background-image: url("fondo.jpg");
  background-repeat: no-repeat;   /* evita mosaico */
  background-size: cover;         /* ajusta para cubrir */
  background-position: center;    /* centra */
}

    /* Header */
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

    /* Contenido principal */
    .contenido {
  background: #d9d9d9;
  padding: 30px;
  max-width: 500px;
  text-align: center;
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
  border-radius: 8px;

  /* Centrado absoluto */
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}

    .contenido h2 {
      margin-top: 0;
    }

   
  </style>
</head>
<body>

  <header>
    <h1>Laboratorio</h1>
    <nav>
      <a href="laboratorio1.php">Laboratorio 1</a>
      <a href="laboratorio2.php">Laboratorio 2</a>
      <a href="index3.php">Laboratorio 3</a>
      <a href="laboratorio4.php">Laboratorio 4</a>
      <a href="index5.php">Laboratorio 5</a>
    </nav>
  </header>

  <div class="contenido">
    <h2>¡BIENVENIDO!</h2>
    <p>
     
      Aquí encontrara los 5 laboratorios.
    </p>
  </div>

<?php
  require "footer.php";  
  ?>
</body>
</html>
