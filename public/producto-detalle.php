<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cesar's Bookstore - Libros</title>
    <!-- DEBE EMPEZAR CON public/ -->
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
    <body>
        <header>
            <h1>Cesar's Bookstore</h1>
            <nav class="menu-navegacion">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Biblioteca</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <a href="productos.php" class="enlace-volver">&larr; Volver a la biblioteca</a>

            <article class="ficha-producto">
                <img src="https://placehold.co/250x375" alt="Portada de La Insoportable Levedad Del Ser">
                
                <div class="ficha-producto-info">
                    <span class="etiqueta-categoria">Categoría: Amor</span>
                    <h2>La Insoportable Levedad del Ser</h2>
                    <p class="ficha-autor">Autor: Milan Kundera</p>
                    
                    <!-- Bloque de texto largo donde se aprecia el line-height: 1.6 (Ronda 4) -->
                    <p class="ficha-descripcion">
                        Novela que catapultó al éxito al maestro Milan Kundera. Ambientada en la Praga de 1968, explora las relaciones humanas, el peso de las decisiones y la fragilidad de la existencia a través de las vidas entrelazadas de Tomás, Teresa, Sabina y Franz.
                    </p>

                    <p class="ficha-stock">Disponibilidad: 25 ejemplares en stock</p>
                    <p class="tarjeta-producto-precio">Precio: $299.00</p>
                </div>
            </article>
        </main>

        <footer>
            <p>&copy; 2026 Cesar's Bookstore. Todos los derechos Reservados.</p>
        </footer>
    </body>
</html>