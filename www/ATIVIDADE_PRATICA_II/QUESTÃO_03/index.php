<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ler os valores das matrizes do formulário
    $matriz1 = [];
    $matriz2 = [];
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            $matriz1[$i][$j] = (float)$_POST["mat1_{$i}_{$j}"];
            $matriz2[$i][$j] = (float)$_POST["mat2_{$i}_{$j}"];
        }
    }

    // Somar as matrizes
    $resultado = [];
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            $resultado[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
        }
    }

    // Exibir a matriz resultante
    echo "<h2>Matriz Resultante (Soma):</h2>";
    echo "<table border='1'>";
    for ($i = 0; $i < 3; $i++) {
        echo "<tr>";
        for ($j = 0; $j < 3; $j++) {
            echo "<td>" . $resultado[$i][$j] . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
} else {
    // Formulário para entrada das matrizes
    echo "<h1>Entrada das Matrizes 3x3</h1>";
    echo "<form method='post'>";
    echo "<h2>Matriz 1:</h2>";
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            echo "<input type='number' step='any' name='mat1_{$i}_{$j}' required> ";
        }
        echo "<br>";
    }
    echo "<h2>Matriz 2:</h2>";
    for ($i = 0; $i < 3; $i++) {
        for ($j = 0; $j < 3; $j++) {
            echo "<input type='number' step='any' name='mat2_{$i}_{$j}' required> ";
        }
        echo "<br>";
    }
    echo "<input type='submit' value='Somar Matrizes'>";
    echo "</form>";
}
?>
