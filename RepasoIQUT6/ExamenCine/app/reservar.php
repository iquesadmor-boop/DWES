<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Reservar Entradas</h1>
    <form action="" method="POST">
        <input type = "text" name="nombreCliente" placeholder="Nombre"><br><br>
        <input type = "number" name="numeroEntradas" placeholder="Numero Entradas"><br><br>
        <input type = "date" name="fechaReserva" placeholder="Fecha Reserva"><br><br>
        <?php
            require_once __DIR__ . '\peliculaDAO.php';
            PeliculaDAO::getPelisTitulo();
        ?> 
        <input type='submit' value='Reservar'> <br>
        <input type='hidden' name='action' value='insertar'>
    </form>
</body>
</html>