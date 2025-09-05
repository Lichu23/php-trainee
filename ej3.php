<!DOCTYPE html>
<html>
<head>
    <title>Ejercicio 3</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 5px; text-align: center; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Tabla de multiplicar del 1 al 10</h2>
    <table>
        <tr>
            <th></th>
            <?php
            for ($col = 1; $col <= 10; $col++) {
                echo "<th>$col</th>";
            }
            ?>
        </tr>

        <?php
        for ($fila = 1; $fila <= 10; $fila++) {
            echo "<tr>";
            echo "<th>$fila</th>"; 
            for ($col = 1; $col <= 10; $col++) {
                echo "<td>" . ($fila * $col) . "</td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
