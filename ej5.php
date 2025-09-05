<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 5</title>
 
</head>
<body>
    <h2>Triángulo de asteriscos</h2>
    <pre>
<?php
$filas = 5; 

for ($i = 1; $i <= $filas; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "\n"; 
}
?>
    </pre>
</body>
</html>
