<?php 
declare(strict_types=1);

require_once __DIR__ . '/../src/modelos/Categoria.php';
require_once __DIR__ . '/../src/modelos/Producto.php';

$amor = new Categoria('Amor');
$terror = new Categoria('Terror');

echo $amor->obtenerNombre() . '<br>';
echo $terror->obtenerNombre() . '<br>-------------------<br>';

$libro1 = Producto::desdeArreglo([
    'id' => 1,
    'nombre' => 'La Insoportable Levedad Del Ser',
    'autor' => 'Milan Kundera',
    'categoria' => 'Amor',
    'precio' => 299.00,
    'descripcion' => 'Novela que catapultó al éxito al maestro Milan Kundera.',
    'stock' => 25,
    'imagen' => 'https://placehold.co/200x300?text=Kundera'
]);

echo $libro1->obtenerNombre() . ' — ' . $libro1->obtenerAutor() . ' (' . $libro1->obtenerCategoria()->obtenerNombre() . ') y cuesta ' . $libro1->obtenerPrecioFormateado() . '<br>';
echo $libro1->estaDisponible() ? 'Disponible en biblioteca' : 'Agotado';

echo '<br><br>';

$libro2 = Producto::desdeArreglo([
    'id' => 2,
    'nombre' => 'Extrañas',
    'autor' => 'Guillermo Arriaga',
    'categoria' => 'Terror',
    'precio' => 499.00,
    'descripcion' => 'Una historia gótica sobre la obsesión por la ciencia y la condición humana.',
    'stock' => 0,
    'imagen' => 'https://placehold.co/200x300?text=Arriaga'
]);

echo $libro2->obtenerNombre() . ' — ' . $libro2->obtenerAutor() . ' (' . $libro2->obtenerCategoria()->obtenerNombre() . ') y cuesta ' . $libro2->obtenerPrecioFormateado() . '<br>';
echo $libro2->estaDisponible() ? 'Disponible en biblioteca' : 'Agotado';