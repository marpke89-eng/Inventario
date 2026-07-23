<?php
require_once 'Electronico.php';
require_once 'Alimento.php';

echo "<h2>--- SISTEMA DE GESTIÓN DE INVENTARIOS (PHP POO) ---</h2>";

// Uso de Polimorfismo: Un arreglo guarda diferentes clases hijas de Producto
$inventario = [];

// Instanciamos los objetos pasando los datos requeridos
$inventario[] = new Electronico("Smartphone Samsung", 500.00, 12, 12);
$inventario[] = new Alimento("Leche Entera 1L", 3.00, 45, 0.50);
$inventario[] = new Electronico("Laptop Gamer", 1200.00, 4, 24);

// El ciclo ejecuta de forma polimórfica el método 'mostrarDetalles' según corresponda
foreach ($inventario as $producto) {
    $producto->mostrarDetalles();
}
?>
