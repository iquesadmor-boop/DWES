<?php
// Script de pruebas del examen. NO hay que modificarlo.
// Ejecútalo desde XAMPP: http://localhost/UT4ExamenAL/index.php
header('Content-Type: text/plain; charset=utf-8');

require_once 'Resumible.php';
require_once 'Suspendible.php';
require_once 'PuedeModerar.php';
require_once 'PuedeSuspender.php';
require_once 'Publicacion.php';
require_once 'Usuario.php';
require_once 'Estandar.php';
require_once 'Moderador.php';
require_once 'Administrador.php';
require_once 'RedSocial.php';

/** Ejecuta una prueba y captura cualquier error para que el resto siga funcionando. */
function prueba(string $titulo, callable $fn): void
{
    echo "\n##### $titulo #####\n";
    try {
        $fn();
    } catch (Throwable $e) {
        echo "  >> ERROR: " . $e->getMessage() . "\n";
    }
}

/** Crea una red social nueva con los mismos usuarios para cada prueba. */
function redDePrueba(): RedSocial
{
    $red = new RedSocial("Conecta");
    $red->incluirEstandar("Ana");                    // id 1 (límite 3)
    $red->incluirEstandar("Bruno", true);            // id 2 (verificado: límite 5)
    $red->incluirModerador("Carla", "Deportes");     // id 3
    $red->incluirModerador("Dani", "Música");        // id 4
    $red->incluirAdministrador("Root");              // id 5
    $red->incluirEstandar("Elena");                  // id 6
    return $red;
}

prueba("PREGUNTA 1 - Clase abstracta", function () {
    $r = new ReflectionClass('Usuario');
    echo "Usuario es abstracta: " . ($r->isAbstract() ? "SI" : "NO") . "\n";
    $abstractos = array_map(fn($m) => $m->getName(), $r->getMethods(ReflectionMethod::IS_ABSTRACT));
    sort($abstractos);
    echo "Métodos abstractos: " . implode(", ", $abstractos) . "\n";
    echo "Implementa Suspendible: " . ($r->implementsInterface('Suspendible') ? "SI" : "NO") . "\n";
    echo "Implementa Resumible: " . ($r->implementsInterface('Resumible') ? "SI" : "NO") . "\n";
    //echo "Constante MAX_CARACTERES: " . Usuario::MAX_CARACTERES . "\n";
    $u = new Estandar("Test", 99);
    $textos = [
        "\"Hola mundo\"" => "Hola mundo",
        "texto vacío" => "",
        "solo espacios" => "   ",
        "280 caracteres" => str_repeat("a", 280),
        "281 caracteres" => str_repeat("a", 281),
    ];
    foreach ($textos as $descripcion => $texto) {
        echo "esTextoValido($descripcion): " . var_export($u->esTextoValido($texto), true) . "\n";
    }
    try {
        //$x = new Usuario("Test", 1);
        echo "ERROR: se ha podido instanciar Usuario\n";
    } catch (Error $e) {
        echo "Instanciar Usuario falla (correcto): " . $e->getMessage() . "\n";
    }
});

prueba("PREGUNTA 2 - Herencia e interfaces (Moderador)", function () {
    $m = new Moderador("Carla", 3, "Deportes");
    echo $m->muestraResumen() . "\n";
    echo "Tipo: " . $m->tipo() . "\n";
    echo "Límite de publicaciones: " . $m->getLimitePublicaciones() . "\n";
    echo "Sección: " . $m->getSeccion() . "\n";
    $autor = new Estandar("Ana", 1);
    $p = new Publicacion(1, $autor, "Mensaje polémico");
    echo "Antes de moderar, oculta: " . var_export($p->estaOculta(), true) . "\n";
    $m->ocultarPublicacion($p);
    echo "Tras moderar, oculta: " . var_export($p->estaOculta(), true) . "\n";
    //echo "Publicaciones ocultadas por Carla: " . $m->getPublicacionesOcultadas() . "\n";
});

prueba("PREGUNTA 3 - Polimorfismo", function () {
    $red = redDePrueba();
    echo $red->informePermisos();
    echo "Total de publicaciones permitidas: " . $red->totalPublicacionesPermitidas() . "\n";
    $intentos = [
        "Ana (estándar) suspende a Bruno" => fn() => $red->suspenderUsuario(1, 2),
        "Carla (moderadora) suspende a Bruno" => fn() => $red->suspenderUsuario(3, 2),
        "Root suspende a Root" => fn() => $red->suspenderUsuario(5, 5),
        "Root suspende al usuario 99" => fn() => $red->suspenderUsuario(5, 99),
        "Root suspende a Ana" => fn() => $red->suspenderUsuario(5, 1),
    ];
    foreach ($intentos as $descripcion => $accion) {
        try {
            $accion();
            echo "$descripcion -> OK\n";
        } catch (Exception $e) {
            echo "$descripcion -> " . $e->getMessage() . "\n";
        }
    }
    echo "Ana suspendida: " . var_export($red->getUsuario(1)->estaSuspendido(), true) . "\n";
    echo "Bruno suspendido: " . var_export($red->getUsuario(2)->estaSuspendido(), true) . "\n";
});

prueba("PREGUNTA 4 - Arrays de objetos I (publicaciones)", function () {
    $red = redDePrueba();
    $red->getUsuario(6)->suspender();
    $red->publicar(1, "Hola a todos");
    $red->publicar(1, "Mi segundo mensaje");
    $red->publicar(1, "Tercer mensaje");
    echo "Ana tiene " . $red->getUsuario(1)->numPublicaciones() . " publicaciones.\n";
    $intentos = [
        "Ana publica una cuarta (límite 3)" => fn() => $red->publicar(1, "Cuarta"),
        "Bruno publica un texto vacío" => fn() => $red->publicar(2, "   "),
        "Bruno publica 281 caracteres" => fn() => $red->publicar(2, str_repeat("a", 281)),
        "Usuario 99 inexistente" => fn() => $red->publicar(99, "Hola"),
        "Elena (suspendida) publica" => fn() => $red->publicar(6, "Hola"),
    ];
    foreach ($intentos as $descripcion => $accion) {
        try {
            $accion();
            echo "$descripcion -> OK (no debería)\n";
        } catch (Exception $e) {
            echo "$descripcion -> " . $e->getMessage() . "\n";
        }
    }
    $red->publicar(2, "Primer mensaje de Bruno");
    echo "Publicaciones en la red: " . count($red->getPublicaciones()) . "\n";
    echo "Id de la última publicación: " . array_key_last($red->getPublicaciones()) . "\n";
    try {
        $red->eliminarPublicacion(2, 1);
        echo "Bruno elimina la publicación 1 -> OK (no debería)\n";
    } catch (Exception $e) {
        echo "Bruno elimina la publicación 1 (de Ana) -> " . $e->getMessage() . "\n";
    }
    $red->eliminarPublicacion(1, 1);
    echo "Ana elimina su publicación 1. Ana tiene " . $red->getUsuario(1)->numPublicaciones()
        . " publicaciones y la red " . count($red->getPublicaciones()) . ".\n";
    $red->publicar(1, "Vuelvo a publicar");
    echo "Ana vuelve a publicar -> OK\n";
});

prueba("PREGUNTA 5 - Arrays de objetos II (listados y filtros)", function () {
    $red = redDePrueba();
    $red->publicar(1, "Hola a todos");
    $red->publicar(1, "Mi segundo mensaje");
    $red->publicar(2, "Primer mensaje de Bruno");
    $red->publicar(3, "Buen partido ayer");
    // $red->getUsuario(3)->ocultarPublicacion($red->getPublicacion(2));
    $red->getUsuario(6)->suspender();
    echo $red->listarUsuarios();
    echo $red->listarPublicaciones();
    echo "Publicaciones de Ana:\n" . $red->getUsuario(1)->listaPublicaciones();
    echo "Publicaciones de Dani:\n" . $red->getUsuario(4)->listaPublicaciones();
    echo "Publicaciones visibles (ids): ";
    echo implode(", ", array_map(fn($p) => $p->getId(), $red->publicacionesVisibles())) . "\n";
    echo "Usuarios activos: ";
    echo implode(", ", array_map(fn($u) => $u->nombre, $red->usuariosActivos())) . "\n";
});

prueba("PREGUNTA 6 - Ordenamiento", function () {
    $red = redDePrueba();
    $red->publicar(1, "Hola a todos");               // id 1
    $red->publicar(1, "Mi segundo mensaje");         // id 2
    $red->publicar(2, "Primer mensaje de Bruno");    // id 3
    $red->publicar(2, "Segundo de Bruno");           // id 4
    $red->publicar(2, "Tercero de Bruno");           // id 5
    $red->publicar(3, "Buen partido ayer");          // id 6
    $likes = [1 => 5, 2 => 12, 3 => 12, 4 => 0, 5 => 7, 6 => 3];
    foreach ($likes as $id => $n) {
        for ($i = 0; $i < $n; $i++) {
            $red->getPublicacion($id)->darLike();
        }
    }
    echo "Publicaciones por likes (mayor a menor, empate por id):\n";
    foreach ($red->ordenarPublicacionesPorLikes() as $p) {
        echo sprintf("  [%d] %2d likes\n", $p->getId(), $p->getLikes());
    }
    echo "Usuarios por nombre (A-Z):\n";
    foreach ($red->ordenarUsuariosPorNombre() as $u) {
        echo "  " . $u->nombre . "\n";
    }
    echo "Usuarios por nº de publicaciones (mayor a menor, empate por nombre):\n";
    foreach ($red->ordenarUsuariosPorPublicaciones() as $u) {
        echo sprintf("  %-6s %d\n", $u->nombre, $u->numPublicaciones());
    }
    echo "El array original no se ha modificado (primer usuario sigue siendo): "
        . array_values($red->getUsuarios())[0]->nombre . "\n";
});
