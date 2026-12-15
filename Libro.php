<?php

class Libro {
    // Atributos
    private $titulo;
    private $autor;
    private $genero;
    private $fechaPublicacion;
    private $precio;
    private $paginas;

     // Constructor
    public function __construct($titulo, $autor, $genero, $fechaPublicacion, $precio, $paginas) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->genero = $genero;
        $this->fechaPublicacion = $fechaPublicacion;
        $this->precio = $precio;
        $this->paginas = $paginas;
    }

    // Destructor
    public function __destruct() {
        echo "<br>El objeto Libro ha sido destruido.";
    }

    // GETTERS
    public function getTitulo() {
        return $this->titulo;
    }

    public function getAutor() {
        return $this->autor;
    }

    public function getGenero() {
        return $this->genero;
    }

    public function getFechaPublicacion() {
        return $this->fechaPublicacion;
    }

    public function getPrecio() {
        return $this->precio;
    }

    public function getPaginas() {
        return $this->paginas;
    }

    // SETTERS
    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function setAutor($autor) {
        $this->autor = $autor;
    }
    
    public function setGenero($genero) {
        $this->genero = $genero;
    }

    public function setFechaPublicacion($fechaPublicacion) {
        $this->getFechaPublicacion = $fechaPublicacion;
    }

    public function setPrecio($precio) {
        $this->precio = $precio;
    }

    public function setPaginas($paginas) {
        $this->paginas = $paginas;
    }

    public function infoLibro() {
        return "Libro:<br>
        Titulo: {$this->titulo}<br>
        Autor: {$this->autor}<br>
        Genero: {$this->genero}<br>
        Fecha de Publicacion: {$this->fechaPublicacion}<br>
        Precio: {$this->precio}<br>
        Paginas: {$this->paginas}<br>";
    }
}

// Crear objeto libro
$libro = new libro(
    "La isla",
    "Brandom Loaiza",
    "Terror",
    12/12/1987,
    50.99,
    520
);

// Mostrar información
echo $libro->infoLibro();

// Modificar autor con setter
$libro->setAutor("Isaac Fernandez");

// Obtener autor con getter
echo "<br><br>Nuevo autor: " . $libro->getAutor();

?>