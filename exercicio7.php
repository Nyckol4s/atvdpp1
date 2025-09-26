<?php
echo "<h2>7. Notas do Aluno</h2>";

if ($_POST) {
    $nota1 = floatval($_POST['nota1']);
    $nota2 = floatval($_POST['nota2']);
    $media = ($nota1 + $nota2) / 2;
    
    echo "<p>Nota 1: $nota1 | Nota 2: $nota2</p>";
    echo "<p>Média: <strong>" . number_format($media, 1) . "</strong></p>";
    
    if ($media >= 7) {
        echo "<p>Situação: <strong style='color:green'>APROVADO</strong></p>";
    } elseif ($media >= 5) {
        echo "<p>Situação: <strong style='color:orange'>RECUPERAÇÃO</strong></p>";
    } else {
        echo "<p>Situação: <strong style='color:red'>REPROVADO</strong></p>";
    }
}
?>

<form method="POST">
    <input type="number" step="0.1" name="nota1" placeholder="Nota 1" min="0" max="10" required>
    <input type="number" step="0.1" name="nota2" placeholder="Nota 2" min="0" max="10" required>
    <button type="submit">Calcular</button>
</form>

<a href='index.php'>← Voltar</a>