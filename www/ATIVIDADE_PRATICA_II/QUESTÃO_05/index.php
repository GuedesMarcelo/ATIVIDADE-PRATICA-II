<?php
// Função para converter Celsius para Fahrenheit
function celsiusParaFahrenheit($celsius) {
    return ($celsius * 9/5) + 32;
}

// Função para converter Fahrenheit para Celsius
function fahrenheitParaCelsius($fahrenheit) {
    return ($fahrenheit - 32) * 5/9;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $temperatura = (float)$_POST['temperatura'];
    $escala = strtoupper($_POST['escala']);

    if ($escala == 'C') {
        $convertida = celsiusParaFahrenheit($temperatura);
        echo "<h2>Conversão:</h2>";
        echo "<p>{$temperatura}°C = {$convertida}°F</p>";
    } elseif ($escala == 'F') {
        $convertida = fahrenheitParaCelsius($temperatura);
        echo "<h2>Conversão:</h2>";
        echo "<p>{$temperatura}°F = {$convertida}°C</p>";
    } else {
        echo "<p>Escala inválida. Use C ou F.</p>";
    }
} else {
    echo "<h1>Conversor de Temperatura</h1>";
    echo "<form method='post'>";
    echo "<label for='temperatura'>Temperatura:</label>";
    echo "<input type='number' step='any' name='temperatura' required><br><br>";
    echo "<label for='escala'>Escala atual:</label>";
    echo "<select name='escala' required>";
    echo "<option value='C'>Celsius</option>";
    echo "<option value='F'>Fahrenheit</option>";
    echo "</select><br><br>";
    echo "<input type='submit' value='Converter'>";
    echo "</form>";
}
?>
