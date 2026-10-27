<?php
    
    $estado = "ENVIADO";
    $color = "gray";
    $diasDesdeEnvio = 5;
    $mensaje = 'Estado descaonocido.';
    $notaAdicional = "";

    switch ($estado) {
       
        case "ENVIADO": 
             $color = "blue";
             $notaAdicional = "Si su paquete no llega de aqui a 2 dias contacte con el servicio";

             echo "<div style='padding:10px; background-color: {$color};
             color: white; border-radius: 5px;'>";

                if ($diasDesdeEnvio > 3){
                    echo "<strong>Estado: </strong> {$mensaje} {$notaAdicional}";
                }

             break;

        case "PENDIENTE":
            $color = "yellow";

             echo "<div style='padding:10px; background-color: {$color};
             color: white; border-radius: 5px;'>";

             break;

        case "ENTREGADO":
            $color = "green";

             echo "<div style='padding:10px; background-color: {$color};
             color: white; border-radius: 5px;'>";

             break;

        case "CANCELADO":
            $color = "red";

             echo "<div style='padding:10px; background-color: {$color};
             color: white; border-radius: 5px;'>";

             break;
    }

?>