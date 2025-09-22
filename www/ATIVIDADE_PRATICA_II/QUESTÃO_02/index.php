<?php

$numeros = [];
$pares = [];
$impares = [];

for ($i = 1; $i <= 10; $i++) {
    echo "Digite o número $i: ";
    fflush(STDOUT);
    $numero = (int) trim(readline());
    $numeros[] = $numero;
    if ($numero % 2 == 0) {
        $pares[] = $numero;
    } else {
        $impares[] = $numero;
    }
}

echo "\nNúmeros pares:\n";
foreach ($pares as $par) {
    echo $par . "\n";
}

echo "\nNúmeros ímpares:\n";
foreach ($impares as $impar) {
    echo $impar . "\n";
}

?>
