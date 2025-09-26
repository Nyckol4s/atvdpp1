<?php
echo "<h2>9. Tabuada</h2>";

if ($_POST) {
    $numero = intval($_POST['numero']);
    echo "<h3>Tabuada do $numero</h3>";
    
    for ($i = 1; $i <= 10; $i++) {
        $resultado = $numero * $i;
        echo "<p>$numero × $i = <strong>$resultado</strong></p>";
    }
}
?>

<form method="POST">
    <input type="number" name="numero" placeholder="Digite um número" required>
    <button type="submit">Gerar Tabuada</button>
</form>

<a href='index.php'>← Voltar</a>