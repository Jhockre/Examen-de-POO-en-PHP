<?php
// Ejercicio3_Producto.php

class Producto {
    private string $nombre;
    private float $precio;
    private int $stock;

    public function __construct(string $nombre, float $precio, int $stock) {
        if ($precio < 0) {
            throw new InvalidArgumentException("El precio no puede ser negativo.");
        }
        if ($stock < 0) {
            throw new InvalidArgumentException("El stock no puede ser negativo.");
        }

        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function mostrarDatos(): void {
        echo "Producto: {$this->nombre}\n";
        echo "Precio: Q" . number_format($this->precio, 2) . "\n";
        echo "Stock: {$this->stock} unidades\n";
    }

    public function aplicarDescuento(float $porcentaje): void {
        if ($porcentaje < 0 || $porcentaje > 100) {
            throw new InvalidArgumentException("El descuento debe estar entre 0 y 100%.");
        }

        $descuento = $this->precio * ($porcentaje / 100);
        $this->precio -= $descuento;
    }
}

// --- Ejemplo de uso ---
try {
    $producto = new Producto("Laptop Lenovo", 5000, 10);

    echo "Datos iniciales:\n";
    $producto->mostrarDatos();

    echo "\nAplicando 15% de descuento...\n";
    $producto->aplicarDescuento(15);

    echo "Después del descuento:\n";
    $producto->mostrarDatos();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
