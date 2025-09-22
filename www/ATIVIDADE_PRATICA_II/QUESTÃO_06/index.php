<?php
// Função para calcular a área do quadrado
function areaQuadrado($lado) {
    return $lado * $lado;
}

// Função para calcular a área do retângulo
function areaRetangulo($base, $altura) {
    return $base * $altura;
}

// Função para calcular a área do círculo
function areaCirculo($raio) {
    return pi() * $raio * $raio;
}

// Solicitar ao usuário a figura geométrica desejada
echo "Escolha a figura geométrica:\n";
echo "1 - Quadrado\n";
echo "2 - Retângulo\n";
echo "3 - Círculo\n";
$opcao = (int)readline("Opção: ");

if ($opcao == 1) {
    $lado = (float)readline("Digite o lado do quadrado: ");
    $area = areaQuadrado($lado);
    echo "Área do quadrado: " . $area . "\n";
} elseif ($opcao == 2) {
    $base = (float)readline("Digite a base do retângulo: ");
    $altura = (float)readline("Digite a altura do retângulo: ");
    $area = areaRetangulo($base, $altura);
    echo "Área do retângulo: " . $area . "\n";
} elseif ($opcao == 3) {
    $raio = (float)readline("Digite o raio do círculo: ");
    $area = areaCirculo($raio);
    echo "Área do círculo: " . number_format($area, 2) . "\n";
} else {
    echo "Opção inválida.\n";
}
?>
