<?php
require_once 'Imprimible.php';

// Clase abstracta que sirve de base para los productos
abstract class Producto implements Imprimible {
    protected $nombre;
    protected $precioBase;
    protected $stock;

    public function __construct($nombre, $precioBase, $stock) {
        $this->nombre = $nombre;
        $this->precioBase = $precioBase;
        $this->stock = $stock;
    }

    // Método abstracto que las subclases deben definir obligatoriamente
    abstract public function calcularPrecioFinal();

    public function getNombre() {
        return $this->nombre;
    }
}
?>
