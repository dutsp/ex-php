<?php
if (isset($_POST['cadastrar'])) {
    echo "<div style='border:1px solid #000; padding:15px; width:300px;'>";
    echo "<h3>Cartão de Cadastro</h3>";
    echo "Nome: " . $_POST['nome'] . "<br>";
    echo "Email: " . $_POST['email'] . "<br>";
    echo "Telefone: " . $_POST['telefone'] . "<br>";
    echo "Nascimento: " . $_POST['nascimento'] . "<br>";
    echo "Cidade: " . $_POST['cidade'] . "<br>";
    echo "Estado: " . $_POST['estado'] . "<br>";
    echo "Sexo: " . $_POST['sexo'] . "<br>";
    echo "Curso: " . $_POST['curso'] . "<br>";
    echo "Observações: " . $_POST['observacoes'] . "<br>";
    echo "</div>";
}
?>

<h2>Ficha de Cadastro</h2>
<form method="post">
    Nome: <input type="text" name="nome" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Telefone: <input type="text" name="telefone" required><br><br>
    Data de nascimento: <input type="date" name="nascimento" required><br><br>
    Cidade: <input type="text" name="cidade" required><br><br>
    Estado: <input type="text" name="estado" required><br><br>
    Sexo:
    <select name="sexo">
        <option value="Feminino">Feminino</option>
        <option value="Masculino">Masculino</option>
        <option value="Outro">Outro</option>
    </select><br><br>
    Curso: <input type="text" name="curso" required><br><br>
    Observações: <textarea name="observacoes"></textarea><br><br>
    <button type="submit" name="cadastrar">Cadastrar</button>
</form>