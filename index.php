
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actividad01_PHP</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="containar">
    <h1>FUN 8</h1>
    <ul>
<li>Funciones1</li>
  <?php
    function saludar(){
    print("Hola mundo");
    echo("Hola Mundo");
    }
  saludar();
  ?>
<li>Funcion2</li>
<?php
    function saludar(){
    print("Nuevo Mundo");
    echo("Nuevo  Mundo");
    }
  saludar();
  ?> 
  <li>Funcion3</li>
  <?php
    function saludar(){
    print("Hola a Todo el Mundo");
    echo("Hola a Todo el Mundo");
    }
  saludar();
  ?> 
<ol>Numero1</ol>
<?php
function suma($a, $b){
print($a ,$b)
}
suma(5, 5)
?>
<ol>Numero1</ol>
 <?php  
function suma($M, $A){
print($M ,$A)
}
suma(10, 10)
?>
<ol>Numero2</ol>
 <?php  
function suma($JGN, $JGN){
print($JGN ,$JGN)
}
suma(100, 100)
?>

<ol>Numero2</ol>
 <?php  
function suma($N, $N){
print($N ,$N)
}
suma(1, 1)
?>
</div>


</body>
</html>