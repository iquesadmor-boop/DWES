<?php

class Persona{

    protected string $nombre;
    protected string $apellidos;
    protected int $anioNacmiento;

    public function __construct(string $nombre, string $apellidos, int $anioNacimiento) {
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->anioNacmiento = $anioNacimiento;
    }

    final function nombreCompleto(){
        return $this->nombre . $this->apellidos;
    }

    public function edad($anioActual){
        return $anioActual - $this->anioNacmiento;
    }

    public function __toString(){
        return " | " . $this->nombre . " | " . $this->apellidos . " | " . $this->anioNacmiento . " | ";
    }


}

class Paciente extends Persona{

    private string $numHistoria;

    #[Override]
    public function __construct(string $nombre, string $apellidos, int $anioNacimiento, string $numHistoria){
        parent::__construct($nombre, $apellidos, $anioNacimiento);
        $this->numHistoria = $numHistoria;
    }


    #[Override]
    public function __toString(){
        return parent::__toString() . " | " . $this->numHistoria;
    }

}

class Medico extends Persona{

    private string $especialidad;
    private int $numColegiado;
    private $listaPacientes = [];

    #[Override]
    public function __construct(string $nombre, string $apellidos, int $anioNacimiento, string $especialidad, int $numColegiado){
        parent::__construct($nombre, $apellidos, $anioNacimiento);
        $this->especialidad = $especialidad;
        $this->numColegiado = $numColegiado;
    }

    public function asignarPaciente(Paciente $paciente){
        $asig = false;

        foreach ($this->listaPacientes as $p) {
            if ($p == $paciente){
                $asig = true;
            }
        }

        if (!$asig){
            array_push($this->listaPacientes, $paciente);
        }
    }

    public function numPacientes(){
        return count($this->listaPacientes + 1);
    }

    public function listarPacientes(){
        foreach ($this->listaPacientes as $p) {
            $p->__toString();
        }
    }

    public function __toString(){
        return "Dr(a)" . parent::__toString() . " | " . $this->especialidad . " | " . $this->numColegiado ;
    }
}

$m1 = new Medico("Carmen","Ortega Ruiz", 1978, "Medicina de familia", 28/1234);
$m2 = new Medico("Marta","Gil Serrano", 1985, "Pediatría", 28/5678);

?>