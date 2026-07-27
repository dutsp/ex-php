<?php
if (isset($_POST['op'])) {
    $num1 = (float) $_POST['num1'];
    $num2 = (float) $_POST['num2'];
    $op = $_POST['op'];

    if ($op == "somar") {
        echo "Resultado: " . ($num1 + $num2);
    } elseif ($op == "subtrair") {
        echo "Resultado: " . ($num1 - $num2);
    } elseif ($op == "multiplicar") {
        echo "Resultado: " . ($num1 * $num2);
    } elseif ($op == "dividir") {
        echo $num2 != 0
            ? "Resultado: " . ($num1 / $num2)
            : "Não é possível dividir por zero";
    }
}
?>

<form method="post">
    Número 1: <input type="text" name="num1" required><hr><hr>
    Número 2: <input type="text" name="num2" required><hr><hr>
    <button type="submit" name="op" value="somar">Somar</button>
    <button type="submit" name="op" value="subtrair">Subtrair</button>
    <button type="submit" name="op" value="multiplicar">Multiplicar</button>
    <button type="submit" name="op" value="dividir">Dividir</button>
</form>