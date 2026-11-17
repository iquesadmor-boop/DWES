<?php

function dsnMysql(
    string $host,
    string $dbname,
    int $port = 3306,
    string $charset = 'utf8mb4'
): string {
    return "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";
}

// Generación del DSN para MariaDB (puerto 3306, base de datos 'instituto')
$dsn = dsnMysql('localhost', 'instituto', 3306);

// Comprobación de la cadena devuelta
echo $dsn;
