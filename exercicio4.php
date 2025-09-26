<?php
echo "<h2>4. Conversão de Tipos</h2>";

if ($_POST) {
    $decimal = floatval($_POST['decimal']);
    echo "<p>Número original: $decimal</p>";
    echo "<p>Arredondado para cima: " . ceil($decimal) . "</p>";
    echo "<p>Arredondado para baixo: " . floor($decimal) . "</p>";
    echo "<p>Convertido para inteiro: " . intval($decimal) . "</p>";
}
?>

<form method="POST">
    <input type="number" step="0.01" name="decimal" placeholder="Número decimal" required>
    <button type="submit">Converter</button>
</form>

<a href='index.php'>← Voltar</a>