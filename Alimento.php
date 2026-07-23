<?php
require_once 'Producto.php';

class Electronico extends Producto {
    private $garantiaMeses;

    public function __construct($nombre, $precioBase, $stock, $garantiaMeses) {
        parent::__construct($nombre, $precioBase, $stock); // Llama al constructor de Producto
        $this->garantiaMeses = $garantiaMeses;
    }

    // Polimorfismo: Calcula el precio sumando un 16% de impuesto digital
    public function calcularPrecioFinal() {
        return $this->precioBase * 1.16;
    }

    public function mostrarDetalles() {
        echo "[Electrónico] " . $this->nombre . " | Stock: " . $this->stock . 
             " | Garantía: " . $this->garantiaMeses . " meses | Precio Total: $" . number_format($this->calcularPrecioFinal(), 2) . "<br>";
    }
}
?>
