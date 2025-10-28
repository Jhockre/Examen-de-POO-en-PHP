<?php
// Ejercicio7_Empleado.php

class Empleado {
    private string $nombre;
    private float $salario;

    public function __construct(string $nombre, float $salario) {
        if ($salario < 0) {
            throw new InvalidArgumentException("El salario no puede ser negativo.");
        }
        $this->nombre = $nombre;
        $this->salario = $salario;
    }

    // Mostrar datos del empleado
    public function mostrarDatos(): void {
        echo "Empleado: {$this->nombre}\n";
        echo "Salario actual: Q" . number_format($this->salario, 2) . "\n";
    }

    // Calcular y aplicar un aumento según porcentaje
    public function aplicarAumento(float $porcentaje): void {
        if ($porcentaje < 0) {
            throw new InvalidArgumentException("El porcentaje no puede ser negativo.");
        }

        $aumento = $this->salario * ($porcentaje / 100);
        $this->salario += $aumento;

        echo "Se aplicó un aumento del {$porcentaje}% (Q" . number_format($aumento, 2) . ").\n";
        echo "Nuevo salario: Q" . number_format($this->salario, 2) . "\n";
    }

    // Obtener el salario actual (por si se necesita en otra parte)
    public function getSalario(): float {
        return $this->salario;
    }

    // Obtener el nombre
    public function getNombre(): string {
        return $this->nombre;
    }
}

// -------- Ejemplo de uso --------
try {
    $empleado1 = new Empleado("Jhon Gonzalez", 3500.00);

    echo "=== Información del Empleado ===\n";
    $empleado1->mostrarDatos();

    echo "\nAplicando aumento del 10%...\n";
    $empleado1->aplicarAumento(10);

    echo "\nAplicando aumento adicional del 5%...\n";
    $empleado1->aplicarAumento(5);

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
