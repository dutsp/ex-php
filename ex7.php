<?php
function calcular($a, $b) {
    $soma = $a + $b;
    $subtracao = $a - $b;
    $frase = "A soma de $a e $b é $soma, e a subtração é $subtracao. Faça ou não faça. Não existe tentar";

    return [
        "soma" => $soma,
        "subtracao" => $subtracao,
        "frase" => $frase
    ];
} 

$a = (float) readline("Digite o primeiro número: ");
$b = (float) readline("Digite o segundo número: ");

$resultado = calcular($a, $b);

echo "Soma: " . $resultado["soma"] . "\n";
echo "Subtração: " . $resultado["subtracao"] . "\n";
echo "Frase: " . $resultado["frase"] . "\n";