<?php
echo "<h2>Clientes</h2>";
echo "<p>Lista de clientes atendidos</p>";

// Exemplo de clientes
$clientes = [
    "João Lucas",
    "Maria Bonita",
    "Empresa bibu",
    "Luan Silveira"
];

// Exibe como lista
echo "<ul>";
foreach ($clientes as $cliente) {
    echo "<li>$cliente</li>";
}
echo "</ul>";
?>
