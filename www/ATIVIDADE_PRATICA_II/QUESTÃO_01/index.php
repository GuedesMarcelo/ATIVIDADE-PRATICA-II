<?php

$fruits = [];

for ($i = 1; $i <= 5; $i++) {
    echo "Digite a fruta $i: ";
    $fruit = trim(fgets(STDIN));
    $fruits[] = $fruit;
}

sort($fruits);

echo "Frutas em ordem alfabética:\n";
foreach ($fruits as $fruit) {
    echo $fruit . "\n";
}

?>