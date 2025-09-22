<?php
// Criar duas matrizes 3x3 preenchidas com números fornecidos pelo usuário
$matriz1 = [];
$matriz2 = [];

echo "Digite os valores para a Matriz 1 (3x3):\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz1[$i][$j] = (float)readline("Matriz1[{$i}][{$j}]: ");
    }
}

echo "\nDigite os valores para a Matriz 2 (3x3):\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz2[$i][$j] = (float)readline("Matriz2[{$i}][{$j}]: ");
    }
}

// Somar as duas matrizes
$resultado = [];
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $resultado[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
    }
}

// Exibir a matriz resultante
echo "\nMatriz Resultante (Soma):\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $resultado[$i][$j] . " ";
    }
    echo "\n";
}
?>
