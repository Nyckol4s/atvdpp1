<?php
echo "<h2>5. Número Par ou Ímpar</h2>";

if ($_POST) {
    $numero = intval($_POST['numero']);
    if ($numero % 2 == 0) {
        echo "<p>O número <strong>$numero</strong> é <strong>PAR</strong></p>";
    } else {
        echo "<p>O número <strong>$numero</strong> é <strong>ÍMPAR</strong></p>";
    }
}
?>

<form method="POST">
    <input type="number" name="numero" placeholder="Digite um número" required>
    <button type="submit">Verificar</button>
</form>

<a href='index.php'>← Voltar</a>