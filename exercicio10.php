<?php
echo "<h2>10. Somatório</h2>";

if ($_POST) {
    $n = intval($_POST['numero']);
    $soma = 0;
    
    for ($i = 1; $i <= $n; $i++) {
        $soma += $i;
    }
    
    echo "<p>Somatório de 1 até $n = <strong>$soma</strong></p>";
}
?>

<form method="POST">
    <input type="number" name="numero" placeholder="Digite um número N" min="1" required>
    <button type="submit">Calcular</button>
</form>

<a href='index.php'>← Voltar</a>