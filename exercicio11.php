<?php
echo "<h2>11. Lista de Frutas</h2>";

$frutas = ["Maçã", "Banana", "Laranja", "Uva", "Morango"];

echo "<h3>Lista de Frutas:</h3>";
echo "<ul>";

foreach ($frutas as $fruta) {
    echo "<li>$fruta</li>";
}

echo "</ul>";
echo "<a href='index.php'>← Voltar</a>";
?>