<?php
echo "<h2>6. Maioridade</h2>";

if ($_POST) {
    $idade = intval($_POST['idade']);
    if ($idade >= 18) {
        echo "<p>Com <strong>$idade anos</strong> você é <strong>MAIOR</strong> de idade</p>";
    } else {
        echo "<p>Com <strong>$idade anos</strong> você é <strong>MENOR</strong> de idade</p>";
    }
}
?>

<form method="POST">
    <input type="number" name="idade" placeholder="Digite sua idade" min="0" max="150" required>
    <button type="submit">Verificar</button>
</form>

<a href='index.php'>← Voltar</a>