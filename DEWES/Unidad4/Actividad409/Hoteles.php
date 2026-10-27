<?php

abstract class Habitacion{

    protected $numero;
    protected $precioNoche;

    public function __construct(int $numero, float $precioNoche){
        $this->numero = $numero;
        $this->precioNoche = $precioNoche;
    }

    abstract function calcularPrecio(int $noches);

    public function getNumeroHabitacion(){
        return $this->numero;
    }

    public function describir(){
        return "| Numero: " . $this->numero . " | Precio " . $this->precioNoche . " | ";
    }

}

class HabitacionIndividual extends Habitacion{
    
    public function __construct(int $numero, float $precioNoche){
        parent::__construct($numero, $precioNoche);
    }

    
    function calcularPrecio(int $noches){
        return $noches * $this->precioNoche;
    }

}


class HabitacionDoble extends Habitacion{

    protected bool $desayuno;

    public function __construct(int $numero, float $precioNoche, bool $desayuno){
        parent::__construct($numero, $precioNoche);
        $this->desayuno = $desayuno;
    }

    function calcularPrecio(int $noches){
        if ($this->desayuno === true){
            return $noches * $this->precioNoche + 12;
        } else {
            return $noches * $this->precioNoche;
        }
        
    }

}

class Suite extends HabitacionDoble{

    private bool $jacuzzi;

    #[Override]
    public function __construct(int $numero, float $precioNoche, bool $desayuno, bool $jacuzzi){
        parent::__construct($numero, $precioNoche, $desayuno);
        $this->jacuzzi = $jacuzzi;
    }

    #[Override]
    function calcularPrecio(int $noches){
        if($this->jacuzzi){
            $pr = parent::calcularPrecio($noches);
            $pr = $pr * 1.5;
            $pr = 25 * $noches;
            return $pr;
        } else {
            $pr = parent::calcularPrecio($noches);
            $pr = $pr * 1.5;
            return $pr;
        }
        
    }

}

class Reserva{

    private $cliente;
    private Habitacion $habitacion;
    private DateTimeImmutable $entrada;
    private DateTimeImmutable $salida;

    public function __construct(string $cliente, Habitacion $habitacion, DateTimeImmutable $entrada, DateTimeImmutable $salida){
        if ($salida > $entrada){
            $this->cliente = $cliente;
            $this->habitacion = $habitacion;
            $this->entrada = $entrada;
            $this->salida = $salida;
        }
    }

    public function getHabitacion(){
        return $this->habitacion;
    }

    public function noches(){
        $noches = $this->entrada->diff($this->salida);
        $noches = $noches->days;
        return $noches;
    }

    public function importe(int $noches){
        return $this->habitacion->calcularPrecio($noches);
    }

    public function solapaCon(DateTimeImmutable $entrada, DateTimeImmutable $salida){
        return ($this->$entrada <= $salida && $entrada <= $this->salida);
    }

}


class Hotel{

    private string $nombre;
    private $habitaciones = [];
    private $reservas = [];

    public function __construct(string $nombre, array $habitaciones, array $reservas){
        $this->nombre = $nombre;
        $this->habitaciones = $habitaciones;
        $this->reservas = $reservas;
    }

    public function agregarHabitacion(Habitacion $hab){
        array_push($this->habitaciones, $hab);
    }

    public function reservar(string $cliente, int $numH, DateTimeImmutable $entrada, DateTimeImmutable $salida){
        for ($i=0; $i < count($this->habitaciones); $i++) { 
            if ($this->habitaciones[$i]->getNumero == $numH){
                $h = $this->habitaciones[$i];
            }
        }

        for ($i=0; $i < count($this->reservas); $i++) { 
            if (!$this->reservas[$i]->solapaCon($entrada, $salida)){
                if($this->reservas[$i]->getHabitacion() === $h){
                    new Reserva($cliente,$h, $entrada, $salida);
                }
            }
        }
        
    }

    public function ingresosPrevistos(){
        for ($i=0; $i < count($this->reservas); $i++) { 
            $noches = $this->reservas[$i]->noches();
            $this->reservas[$i]->getHabitacion()->calcularPrecio($noches);
        }

    }

    public function reservasDe(string $cliente){
        $rClie = [];

        for ($i=0; $i < count($this->reservas); $i++) { 
            if ($this->reservas[$i]->getCliente() === $cliente){
                array_push($rClie, $this->reservas[$i]);
            }
        }

        print($rClie);
        
    }



}



?>