<?php
echo "<h2>15. Calculadora Simples</h2>";

if ($_POST) {
    $num1 = floatval($_POST['num1']);
    $num2 = floatval($_POST['num2']);
    $operacao = $_POST['operacao'];
    $resultado = 0;
    
    switch ($operacao) {
        case 'soma':
            $resultado = $num1 + $num2;
            $simbolo = "+";
            break;
        case 'subtracao':
            $resultado = $num1 - $num2;
            $simbolo = "-";
            break;
        case 'multiplicacao':
            $resultado = $num1 * $num2;
            $simbolo = "×";
            break;
        case 'divisao':
            if ($num2 != 0) {
                $resultado = $num1 / $num2;
                $simbolo = "÷";
            } else {
                $resultado = "Erro: Divisão por zero!";
                $simbolo = "÷";
            }
            break;
    }
    
    echo "<p><strong>Resultado:</strong> $num1 $simbolo $num2 = $resultado</p>";
}
?>

<form method="POST">
    <input type="number" step="any" name="num1" placeholder="Primeiro número" required>
    
    <select name="operacao" required>
        <option value="soma">Soma (+)</option>
        <option value="subtracao">Subtração (-)</option>
        <option value="multiplicacao">Multiplicação (×)</option>
        <option value="divisao">Divisão (÷)</option>
    </select>
    
    <input type="number" step="any" name="num2" placeholder="Segundo número" required>
    <button type="submit">Calcular</button>
</form>

<a href='index.php'>← Voltar</a>