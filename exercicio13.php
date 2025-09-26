<?php
echo "<h2>13. Contador de Vogais</h2>";

function contarVogais($palavra) {
    $vogais = ['a', 'e', 'i', 'o', 'u'];
    $contador = 0;
    
    foreach (str_split(strtolower($palavra)) as $letra) {
        if (in_array($letra, $vogais)) {
            $contador++;
        }
    }
    
    return $contador;
}

if ($_POST) {
    $palavra = $_POST['palavra'];
    $quantidade = contarVogais($palavra);
    
    echo "<p>Palavra: <strong>$palavra</strong></p>";
    echo "<p>Quantidade de vogais: <strong>$quantidade</strong></p>";
}
?>

<form method="POST">
    <input type="text" name="palavra" placeholder="Digite uma palavra" required>
    <button type="submit">Contar Vogais</button>
</form>

<a href='index.php'>← Voltar</a>