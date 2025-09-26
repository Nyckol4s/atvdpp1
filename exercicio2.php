<?php
echo "<h2>2. Variáveis e Operações</h2>";

$num1 = 15;
$num2 = 3;

$soma = $num1 + $num2;
$subtracao = $num1 - $num2;
$multiplicacao = $num1 * $num2;
$divisao = $num1 / $num2;

echo "<p>Números: $num1 e $num2</p>";
echo "<p>Soma: $soma</p>";
echo "<p>Subtração: $subtracao</p>";
echo "<p>Multiplicação: $multiplicacao</p>";
echo "<p>Divisão: " . number_format($divisao, 2) . "</p>";
echo "<a href='index.php'>← Voltar</a>";
?>