<?php
// Ejercicio9_Biblioteca.php

// Clase Libro
class Libro {
    private string $titulo;
    private string $autor;
    private int $anio;

    public function __construct(string $titulo, string $autor, int $anio) {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anio = $anio;
    }

    public function getTitulo(): string {
        return $this->titulo;
    }

    public function getAutor(): string {
        return $this->autor;
    }

    public function getAnio(): int {
        return $this->anio;
    }

    public function __toString(): string {
        return "\"{$this->titulo}\" de {$this->autor} ({$this->anio})";
    }
}

// Clase Biblioteca
class Biblioteca {
    /** @var Libro[] */
    private array $libros = [];

    // Agregar un libro a la biblioteca
    public function agregarLibro(Libro $libro): void {
        $this->libros[] = $libro;
    }

    // Listar todos los libros
    public function listarLibros(): void {
        if (empty($this->libros)) {
            echo "La biblioteca está vacía.\n";
            return;
        }

        echo "📚 Libros en la biblioteca:\n";
        foreach ($this->libros as $libro) {
            echo "- $libro\n";
        }
    }

    // Buscar un libro por título (insensible a mayúsculas/minúsculas)
    public function buscarPorTitulo(string $tituloBuscado): ?Libro {
        foreach ($this->libros as $libro) {
            if (strcasecmp($libro->getTitulo(), $tituloBuscado) === 0) {
                return $libro;
            }
        }
        return null;
    }
}

// -------- Ejemplo de uso --------
try {
    $biblioteca = new Biblioteca();

    // Agregar libros
    $biblioteca->agregarLibro(new Libro("Cien Años de Soledad", "Gabriel García Márquez", 1967));
    $biblioteca->agregarLibro(new Libro("El Señor de los Anillos", "J.R.R. Tolkien", 1954));
    $biblioteca->agregarLibro(new Libro("Don Quijote de la Mancha", "Miguel de Cervantes", 1605));
    $biblioteca->agregarLibro(new Libro("1984", "George Orwell", 1949));

    // Mostrar todos los libros
    $biblioteca->listarLibros();
    echo "\n";

    // Buscar un libro existente
    $tituloBuscado = "1984";
    echo "🔎 Buscando el libro \"$tituloBuscado\"...\n";
    $resultado = $biblioteca->buscarPorTitulo($tituloBuscado);
    if ($resultado) {
        echo "✅ Libro encontrado: $resultado\n";
    } else {
        echo "❌ No se encontró el libro \"$tituloBuscado\".\n";
    }

    // Buscar un libro inexistente
    $tituloBuscado = "Harry Potter";
    echo "\n🔎 Buscando el libro \"$tituloBuscado\"...\n";
    $resultado = $biblioteca->buscarPorTitulo($tituloBuscado);
    if ($resultado) {
        echo "✅ Libro encontrado: $resultado\n";
    } else {
        echo "❌ No se encontró el libro \"$tituloBuscado\".\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
