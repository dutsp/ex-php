<?php
$numero1 = readline("Digite o primeiro número: ");
$numero2 = readline("Digite o segundo número: ");
$operacao = readline("Digite a operação (+, -, *, /): ");

$numero1 = (float) $numero1;
$numero2 = (float) $numero2;

if ($operacao == "+") {
    echo $numero1 + $numero2;
} elseif ($operacao == "-") {
    echo $numero1 - $numero2;
} elseif ($operacao == "*") {
    echo $numero1 * $numero2;
} elseif ($operacao == "/") {
    echo $numero2 != 0 ? $numero1 / $numero2 : "Divisao por zero nao existe";
} else {
    echo "Invalido";
}