<?php

    class Libro{

        private int $id;
        private string $titulo;
        private string $autor;
        private string $categoria;
        private float $precio;
        private bool $prestado;
        private string $editorial;

        public function getId(){
            return $this->id;
        }

        public function getTitulo(){
            return $this->titulo;
        }

        public function getAutor(){
            return $this->autor;
        }

        public function getCategoria(){
            return $this->categoria;
        }

        public function getPrecio(){
            return $this->precio;
        }

        public function getPrestado(){
            return $this->prestado;
        }

        public function setPrestado(bool $prestado){
            $this->prestado = $prestado;
        }

        public function getEditorial(){
            return $this->editorial;
        }

    }

?>