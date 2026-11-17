<?php
require __DIR__ . '/../Ejercicio601/Ejercicio601.php';

$sql = "SELECT nombre, categoria, precio, stock FROM productos ORDER BY precio DESC";

foreach($pdo->query($sql) as $p){
    echo $p["nombre"] . " (" .$p["categoria"] . " )" . number_format((float) $p['precio'], 2, ',', '.') . " - " . $p["stock"] . "\n";
}

$totalProductos = $pdo->query("SELECT COUNT(*) FROM productos")->fetchColumn();

echo "Total de productos " . $totalProductos;
?>