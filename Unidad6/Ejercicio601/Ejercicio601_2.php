<?php
require __DIR__ . '/Ejercicio601.php';

$driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
$esAssoc = ($pdo->getAttribute(PDO::ATTR_DEFAULT_FETCH_MODE) === PDO::FETCH_ASSOC) ? 'sí' : 'no';

echo "Conectado con el driver: {$driver}<br>";
echo "Modo de extracción ASSOC activo: {$esAssoc}";



?>