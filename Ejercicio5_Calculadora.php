<?php
// Ejercicio5_Calculadora.php

class Calculadora {
    private array $historial = [];

    // --- Operaciones básicas ---
    public function sumar(float $a, float $b): float {
        $resultado = $a + $b;
        $this->agregarAlHistorial("$a + $b = $resultado");
        return $resultado;
    }

    public function restar(float $a, float $b): float {
        $resultado = $a - $b;
        $this->agregarAlHistorial("$a - $b = $resultado");
        return $resultado;
    }

    public function multiplicar(float $a, float $b): float {
        $resultado = $a * $b;
        $this->agregarAlHistorial("$a × $b = $resultado");
        return $resultado;
    }

    public function dividir(float $a, float $b): float {
        if ($b == 0) {
            throw new DivisionByZeroError("No se puede dividir entre cero.");
        }
        $resultado = $a / $b;
        $this->agregarAlHistorial("$a ÷ $b = $resultado");
        return $resultado;
    }

    // --- Manejo del historial ---
    private function agregarAlHistorial(string $operacion): void {
        $this->historial[] = $operacion;
    }

    public function mostrarHistorial(): void {
        if (empty($this->historial)) {
            echo "No se han realizado operaciones aún.\n";
            return;
        }

        echo "📜 Historial de operaciones:\n";
        foreach ($this->historial as $linea) {
            echo "- $linea\n";
        }
    }

    public function limpiarHistorial(): void {
        $this->historial = [];
        echo "Historial limpiado correctamente.\n";
    }
}

// --- Ejemplo de uso ---
try {
    $calc = new Calculadora();

    echo "Resultados de operaciones:\n";
    echo "Suma: " . $calc->sumar(10, 5) . "\n";
    echo "Resta: " . $calc->restar(10, 3) . "\n";
    echo "Multiplicación: " . $calc->multiplicar(4, 6) . "\n";
    echo "División: " . $calc->dividir(20, 4) . "\n";

    echo "\n";
    $calc->mostrarHistorial();

    echo "\nLimpiando historial...\n";
    $calc->limpiarHistorial();

    echo "\nIntentando mostrar historial vacío:\n";
    $calc->mostrarHistorial();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
