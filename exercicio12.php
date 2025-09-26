<?php
echo "<h2>12. Maior Número</h2>";

function encontrarMaior($numeros) {
    return max($numeros);
}

$array = [23, 45, 12, 67, 34, 89, 5];
$maior = encontrarMaior($array);

echo "<p>Array: [" . implode(", ", $array) . "]</p>";
echo "<p>Maior número: <strong>$maior</strong></p>";
echo "<a href='index.php'>← Voltar</a>";
?>