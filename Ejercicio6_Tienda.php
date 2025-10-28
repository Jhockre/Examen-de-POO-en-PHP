<?php
// Ejercicio6_Tienda.php

// Clase Producto (autocontenida para este ejercicio)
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

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    public function getStock(): int {
        return $this->stock;
    }

    public function tieneStock(): bool {
        return $this->stock > 0;
    }

    public function __toString(): string {
        return "{$this->nombre} - Q" . number_format($this->precio, 2) . " - Stock: {$this->stock}";
    }
}

// Clase Tienda
class Tienda {
    /** @var Producto[] */
    private array $productos = [];

    // Agrega un producto (objeto Producto) a la tienda
    public function agregarProducto(Producto $producto): void {
        $this->productos[] = $producto;
    }

    // Retorna un array con los productos que tienen stock > 0
    public function listarDisponibles(): array {
        $disponibles = [];
        foreach ($this->productos as $p) {
            if ($p->tieneStock()) {
                $disponibles[] = $p;
            }
        }
        return $disponibles;
    }

    // Muestra todos los productos (útil para depurar)
    public function mostrarTodos(): void {
        if (empty($this->productos)) {
            echo "No hay productos en la tienda.\n";
            return;
        }
        echo "Todos los productos:\n";
        foreach ($this->productos as $p) {
            echo "- " . $p . "\n";
        }
    }

    // Muestra solo los productos con stock disponible
    public function mostrarDisponibles(): void {
        $disponibles = $this->listarDisponibles();
        if (empty($disponibles)) {
            echo "No hay productos disponibles (stock = 0).\n";
            return;
        }
        echo "Productos disponibles:\n";
        foreach ($disponibles as $p) {
            echo "- " . $p . "\n";
        }
    }
}

// ---------------- Ejemplo de uso ----------------
try {
    $tienda = new Tienda();

    // Creamos algunos productos
    $p1 = new Producto("Camiseta", 120.00, 5);
    $p2 = new Producto("Pantalón", 250.00, 0);   // sin stock
    $p3 = new Producto("Gorra", 45.50, 12);
    $p4 = new Producto("Calcetines", 25.00, 0);  // sin stock

    // Los agregamos a la tienda
    $tienda->agregarProducto($p1);
    $tienda->agregarProducto($p2);
    $tienda->agregarProducto($p3);
    $tienda->agregarProducto($p4);

    // Mostrar todo (opcional)
    $tienda->mostrarTodos();
    echo "\n";

    // Mostrar solo disponibles
    $tienda->mostrarDisponibles();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
