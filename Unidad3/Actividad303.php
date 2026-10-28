<?php

    $extension = "png";
    
    $icono = match ($extension) {
        "png","jpg","jpeg","webp" => "icon-media",
        "pdf","docx","txt" => "icon-doc",
        "php","js","html","css" => "icon-code",
        default => "icon-file"
    };

    echo $extension;

?>