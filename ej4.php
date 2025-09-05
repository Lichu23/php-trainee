<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 4</title>
    <style>
        th, td { border: 1px solid black; padding: 10px; }
    </style>
</head>
<body>
    <h2>Tabla de temperaturas de 0°C a 100°C</h2>
    <table>
        <tr>
            <th>Temperatura (°C)</th>
        </tr>
        <?php
        for ($t = 0; $t <= 100; $t += 10) {
            if ($t <= 20) {
                $color = "blue";
            } elseif ($t <= 60) {
                $color = "green";
            } elseif ($t <= 80) {
                $color = "yellow";
            } elseif ($t < 100) {
                $color = "orange";
            } else { 
                $color = "red";
            }

            echo "<tr><td style='background-color: $color; color:white'>$t °C</td></tr>";
        }
        ?>
    </table>
</body>
</html>
