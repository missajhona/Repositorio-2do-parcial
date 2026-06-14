<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Mi primer proyecto php</title>
<link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <h1> Bienvenido </h1>
<nav>
    <a href= "php/bases.php">Bases PHP</a>
    <?php 
    $usuario = "Estudiante";
    echo "<p> Hola $usuario </p>";
?>
    <p> Hola <?= $usuario  ?>  </p>
    
    <script src="js/script.js"></script>
    
</body>
</html>