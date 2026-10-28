<?php
$producto = " ";
$precioUnitario = 0.0;
$cantidad = 0;
$aplicaDescuento = true;

$subtotal = $precioUnitario * $cantidad;

if ($aplicaDescuento == true) {
    $descuento = $subtotal * 0.10;
    $subtotal = $subtotal - $descuento;
}

$iva = $subtotal * 0.21;
$total = $iva + $subtotal;

echo "El total es " . $total . " euros";
?>
