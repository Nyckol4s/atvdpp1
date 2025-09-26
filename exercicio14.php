<?php
echo "<h2>14. Cadastro Simples</h2>";

if ($_POST) {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $idade = trim($_POST['idade']);
    
    $erros = [];
    
    if (empty($nome)) $erros[] = "Nome é obrigatório";
    if (empty($email)) $erros[] = "E-mail é obrigatório";
    if (empty($idade)) $erros[] = "Idade é obrigatória";
    
    if (empty($erros)) {
        echo "<h3>Dados Cadastrados:</h3>";
        echo "<table border='1'>";
        echo "<tr><th>Campo</th><th>Valor</th></tr>";
        echo "<tr><td>Nome</td><td>$nome</td></tr>";
        echo "<tr><td>E-mail</td><td>$email</td></tr>";
        echo "<tr><td>Idade</td><td>$idade anos</td></tr>";
        echo "</table>";
    } else {
        echo "<div style='color:red'><strong>Erros:</strong><ul>";
        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }
        echo "</ul></div>";
    }
}
?>

<form method="POST">
    <input type="text" name="nome" placeholder="Nome completo" value="<?= $_POST['nome'] ?? '' ?>">
    <input type="email" name="email" placeholder="E-mail" value="<?= $_POST['email'] ?? '' ?>">
    <input type="number" name="idade" placeholder="Idade" min="0" value="<?= $_POST['idade'] ?? '' ?>">
    <button type="submit">Cadastrar</button>
</form>

<a href='index.php'>← Voltar</a>