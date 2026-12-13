<?php

    class Videojuego{

        private int $id;
        private string $titulo;
        private string $plataforma;
        private string $genero;
        private float $precio;
        private bool $disponible;
        private string $desarrollador;

        public function getId(){
            return $this->id;
        }

        public function getTitulo(){
            return $this->titulo;
        }

        public function getPlataforma(){
            return $this->plataforma;
        }

        public function getGenero(){
            return $this->genero;
        }

        public function getPrecio(){
            return $this->precio;
        }

        public function getDisponible(){
            return $this->disponible;
        }

        public function setDisponible(bool $disponibilidad){
            $this->disponible = $disponibilidad;
        }

        public function getDesarrollador(){
            return $this->desarrollador;
        }

    }

?>