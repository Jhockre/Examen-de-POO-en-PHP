<?php
// Ejercicio2_CuentaBancaria.php

class CuentaBancaria {
    private string $titular;
    private float $saldo;

    public function __construct(string $titular, float $saldoInicial = 0) {
        $this->titular = $titular;

        if ($saldoInicial < 0) {
            throw new InvalidArgumentException("El saldo inicial no puede ser negativo.");
        }

        $this->saldo = $saldoInicial;
    }

    public function depositar(float $monto): void {
        if ($monto <= 0) {
            throw new InvalidArgumentException("El depósito debe ser un monto positivo.");
        }
        $this->saldo += $monto;
    }

    public function retirar(float $monto): void {
        if ($monto <= 0) {
            throw new InvalidArgumentException("El retiro debe ser un monto positivo.");
        }
        if ($monto > $this->saldo) {
            throw new RuntimeException("Fondos insuficientes. No puede dejar la cuenta en negativo.");
        }
        $this->saldo -= $monto;
    }

    public function mostrarSaldo(): void {
        echo "Titular: {$this->titular}\n";
        echo "Saldo actual: Q" . number_format($this->saldo, 2) . "\n";
    }
}

// --- Ejemplo de uso ---
try {
    $cuenta = new CuentaBancaria("Jhon Gonzalez", 500);
    $cuenta->mostrarSaldo();

    echo "\nDepositar Q200...\n";
    $cuenta->depositar(200);
    $cuenta->mostrarSaldo();

    echo "\nRetirar Q100...\n";
    $cuenta->retirar(100);
    $cuenta->mostrarSaldo();

    echo "\nIntentar retirar Q700 (más del saldo disponible)...\n";
    $cuenta->retirar(700);
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
