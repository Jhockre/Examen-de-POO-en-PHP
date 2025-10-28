<?php
// Ejercicio8_Rectangulo.php

class Rectangulo {
    private float $base;
    private float $altura;

    public function __construct(float $base, float $altura) {
        if ($base <= 0 || $altura <= 0) {
            throw new InvalidArgumentException("La base y la altura deben ser mayores que cero.");
        }
        $this->base = $base;
        $this->altura = $altura;
    }

    // --- Métodos para obtener valores ---
    public function getBase(): float {
        return $this->base;
    }

    public function getAltura(): float {
        return $this->altura;
    }

    // --- Calcular el área ---
    public function calcularArea(): float {
        return $this->base * $this->altura;
    }

    // --- Determinar si es un cuadrado ---
    public function esCuadrado(): bool {
        return $this->base === $this->altura;
    }

    // --- Mostrar información ---
    public function mostrarInformacion(): void {
        echo "Rectángulo:\n";
        echo "- Base: {$this->base}\n";
        echo "- Altura: {$this->altura}\n";
        echo "- Área: " . $this->calcularArea() . "\n";

        if ($this->esCuadrado()) {
            echo "- Es un cuadrado ✅\n";
        } else {
            echo "- No es un cuadrado ❌\n";
        }
    }
}

// -------- Ejemplo de uso --------
try {
    echo "=== Rectángulo 1 ===\n";
    $r1 = new Rectangulo(10, 5);
    $r1->mostrarInformacion();

    echo "\n=== Rectángulo 2 ===\n";
    $r2 = new Rectangulo(8, 8);
    $r2->mostrarInformacion();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
