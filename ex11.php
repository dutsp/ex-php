<h2>Calculadora de IMC</h2>
<form method="post">
    Peso (kg): <input type="text" name="peso" required><hr><hr>
    Altura (m): <input type="text" name="altura" required><hr><hr>
    <button type="submit" name="calcular_imc">Calcular</button>
</form>

<?php
if (isset($_POST['calcular_imc'])) {
    $peso = (float) $_POST['peso'];
    $altura = (float) $_POST['altura'];

    if ($altura > 0) {
        $imc = $peso / ($altura * $altura);
        echo "Seu IMC é: " . number_format($imc, 2);
    } else {
        echo "Altura inválida.";
    }
}
?>

<hr>