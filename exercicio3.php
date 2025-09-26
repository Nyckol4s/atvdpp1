<?php
echo "<h2>3. Concatenação de Strings</h2>";

if ($_POST) {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    echo "<p>Olá, <strong>$nome $sobrenome</strong>, seja bem-vindo(a)!</p>";
}
?>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome" required>
    <input type="text" name="sobrenome" placeholder="Sobrenome" required>
    <button type="submit">Enviar</button>
</form>

<a href='index.php'>← Voltar</a>