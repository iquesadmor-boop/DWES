<?php
require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

$unidades = 10;

$smtp = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE stock = 0");
$smtp->execute();

$agotados = $smtp->fetchColumn();

echo "Productos agotados " . $agotados . "\n";

$smtp = $pdo->prepare("UPDATE productos SET stock = $unidades WHERE stock = 0");
$smtp->execute();

$repuestos = $smtp->rowCount();

echo "Productos repuestos " . $repuestos . "\n";

$smtp = $pdo->prepare("SELECT COUNT(*) FROM productos WHERE stock = 0");
$smtp->execute();

$agotadosDespues = $smtp->fetchColumn();

echo "Agotados despúes " . $agotadosDespues . "\n";
?>