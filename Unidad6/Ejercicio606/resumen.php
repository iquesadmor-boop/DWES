<?php

require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

$smtp = $pdo->prepare("SELECT COUNT(*) as productos FROM productos GROUP BY categoria");
$smtp->execute();
$vTotal = 0;

echo "Categorias con productos: " . $smtp->fetchColumn() ."\n";

$smtp = $pdo->prepare("SELECT COUNT(*) as productos, SUM(stock) AS unidades, SUM(precio) as precio FROM productos WHERE categoria = :categoria GROUP BY categoria ");
$smtp->execute(['categoria' => 'Almacenamiento']);
$fila = $smtp->fetch(PDO::FETCH_ASSOC);

$vTotal += (int)$fila['precio'] * (int)$fila['unidades'];

echo "Almacenamiento: " . $fila['productos'] . " productos (" . ($fila['unidades'] ?? 0) . " uds) "  ."\n";

$smtp->execute(['categoria' => 'Monitores']);
$fila = $smtp->fetch(PDO::FETCH_ASSOC);
$vTotal += (int)$fila['precio'] * (int)$fila['unidades'];

echo "Monitores: " . $fila['productos'] . " productos (" . ($fila['unidades'] ?? 0) . " uds)"  ."\n";

$smtp->execute(['categoria' => 'Periféricos']);
$fila = $smtp->fetch(PDO::FETCH_ASSOC);
$vTotal += (int)$fila['precio'] * (int)$fila['unidades'];

echo "Periféricos: " . $fila['productos'] . " productos (" . ($fila['unidades'] ?? 0) . " uds)"  ."\n";

echo "Valor total del inventario: " . $vTotal;
?>