

<!DOCTYPE html>
<html>
<head>
    <title>Ejercicio 2</title>
</head>
<body>
    <?php 
    $suma = 0;
    for($i = 1; $i <= 100; $i++){
         $suma += $i;
        }
        echo "<p>La suma total con <b>for</b> es $suma</p>";
        
        $suma2 = 0;
        $i=1;
        while($i <= 100) {
            $suma2 += $i;
            $i++;
        }
        echo "<p>La suma total con <b>while</b> es $suma2</p>";


        $suma3 = 0;
        $i=1;
        do {
            $suma3 += $i;
            $i++;
        }while($i <= 100);
        echo "<p>La suma total con <b>do while</b> es $suma3</p>";


        ?>
</body>
</html>
