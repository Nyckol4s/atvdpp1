<?php
echo "<h2>8. Contagem de 1 a 10</h2>";
echo "<p>";

for ($i = 1; $i <= 10; $i++) {
    echo "$i ";
    if ($i < 10) echo "→ ";
}

echo "</p>";
echo "<a href='index.php'>← Voltar</a>";
?>