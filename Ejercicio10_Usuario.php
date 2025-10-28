<?php
// Ejercicio10_Usuario.php

class Usuario {
    private string $username;
    private string $passwordHash;

    // Constructor recibe nombre de usuario y contraseña en texto plano
    // y guarda únicamente el hash de la contraseña
    public function __construct(string $username, string $passwordPlain) {
        if (empty($username)) {
            throw new InvalidArgumentException("El nombre de usuario no puede estar vacío.");
        }
        if (empty($passwordPlain)) {
            throw new InvalidArgumentException("La contraseña no puede estar vacía.");
        }

        $this->username = $username;
        // Usamos password_hash para no almacenar la contraseña en claro
        $this->passwordHash = password_hash($passwordPlain, PASSWORD_DEFAULT);
    }

    public function getUsername(): string {
        return $this->username;
    }

    // Verifica si la contraseña ingresada coincide con el hash almacenado
    public function verificarContrasena(string $passwordIngresada): bool {
        return password_verify($passwordIngresada, $this->passwordHash);
    }

    // (Opcional) Para fines de prueba: permite reasignar contraseña usando hash nuevo
    public function cambiarContrasena(string $nuevaPassword): void {
        if (empty($nuevaPassword)) {
            throw new InvalidArgumentException("La nueva contraseña no puede estar vacía.");
        }
        $this->passwordHash = password_hash($nuevaPassword, PASSWORD_DEFAULT);
    }
}

// ---------------- Ejemplo de uso ----------------
try {
    // Crear usuario con contraseña inicial
    $usuario = new Usuario("jhon.gonzalez", "Secreto123");

    echo "Usuario creado: " . $usuario->getUsername() . PHP_EOL;

    // Verificar contraseña correcta
    $intento = "Secreto123";
    echo "Intento con '$intento': ";
    echo $usuario->verificarContrasena($intento) ? "Contraseña correcta ✅" . PHP_EOL : "Contraseña incorrecta ❌" . PHP_EOL;

    // Verificar contraseña incorrecta
    $intento = "Secreto124";
    echo "Intento con '$intento': ";
    echo $usuario->verificarContrasena($intento) ? "Contraseña correcta ✅" . PHP_EOL : "Contraseña incorrecta ❌" . PHP_EOL;

    // Cambiar contraseña y verificar
    $usuario->cambiarContrasena("NuevaClave456");
    echo "Contraseña cambiada. Intentando con 'NuevaClave456': ";
    echo $usuario->verificarContrasena("NuevaClave456") ? "Contraseña correcta ✅" . PHP_EOL : "Contraseña incorrecta ❌" . PHP_EOL;

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
