<?php
// Ejercicio1_Alumno.php

class Alumno {
    private string $nombre;
    private int $edad;

    public function __construct(string $nombre, int $edad) {
        $this->nombre = $nombre;
        $this->edad = $edad;
    }

    // Muestra los datos del alumno
    public function mostrarDatos(): void {
        echo "Nombre: {$this->nombre}\n";
        echo "Edad: {$this->edad}\n";
    }

    // Actualiza la edad (validación básica)
    public function actualizarEdad(int $nuevaEdad): void {
        if ($nuevaEdad <= 0) {
            throw new InvalidArgumentException("La edad debe ser un número positivo.");
        }
        $this->edad = $nuevaEdad;
    }
}

// --- Ejemplo de uso ---
try {
    $alumno = new Alumno("Hugo Chavez", 53);
    echo "Antes de actualizar:\n";
    $alumno->mostrarDatos();

    // Actualizamos la edad
    $alumno->actualizarEdad(21);

    echo "\nDespués de actualizar:\n";
    $alumno->mostrarDatos();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
