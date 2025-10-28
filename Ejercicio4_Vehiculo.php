<?php
// Ejercicio4_Vehiculo.php

class Vehiculo {
    private string $marca;
    private float $velocidad;
    private float $velocidadMaxima;

    public function __construct(string $marca, float $velocidadInicial = 0, float $velocidadMaxima = 200) {
        if ($velocidadInicial < 0) {
            throw new InvalidArgumentException("La velocidad inicial no puede ser negativa.");
        }
        if ($velocidadMaxima <= 0) {
            throw new InvalidArgumentException("La velocidad máxima debe ser mayor que cero.");
        }

        $this->marca = $marca;
        $this->velocidad = $velocidadInicial;
        $this->velocidadMaxima = $velocidadMaxima;
    }

    public function mostrarDatos(): void {
        echo "Marca: {$this->marca}\n";
        echo "Velocidad actual: {$this->velocidad} km/h\n";
        echo "Velocidad máxima: {$this->velocidadMaxima} km/h\n";
    }

    public function acelerar(float $incremento): void {
        if ($incremento <= 0) {
            throw new InvalidArgumentException("El incremento debe ser positivo.");
        }

        $nuevaVelocidad = $this->velocidad + $incremento;

        if ($nuevaVelocidad > $this->velocidadMaxima) {
            $this->velocidad = $this->velocidadMaxima;
            echo "⚠️ Has alcanzado la velocidad máxima de {$this->velocidadMaxima} km/h.\n";
        } else {
            $this->velocidad = $nuevaVelocidad;
        }
    }

    public function frenar(float $decremento): void {
        if ($decremento <= 0) {
            throw new InvalidArgumentException("El decremento debe ser positivo.");
        }

        $nuevaVelocidad = $this->velocidad - $decremento;

        if ($nuevaVelocidad < 0) {
            $this->velocidad = 0;
            echo "🚦 El vehículo se ha detenido completamente.\n";
        } else {
            $this->velocidad = $nuevaVelocidad;
        }
    }
}

// --- Ejemplo de uso ---
try {
    $auto = new Vehiculo("Toyota", 50, 180);

    echo "Estado inicial:\n";
    $auto->mostrarDatos();

    echo "\nAcelerando 60 km/h...\n";
    $auto->acelerar(60);
    $auto->mostrarDatos();

    echo "\nAcelerando 100 km/h (debería llegar al límite)...\n";
    $auto->acelerar(100);
    $auto->mostrarDatos();

    echo "\nFrenando 80 km/h...\n";
    $auto->frenar(80);
    $auto->mostrarDatos();

    echo "\nFrenando 200 km/h (debería detenerse)...\n";
    $auto->frenar(200);
    $auto->mostrarDatos();

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
