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
            <!-- Agregamos clase al nav para la Ronda 2 -->
            <nav class="menu-navegacion">
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Biblioteca</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <div class="encabezado-seccion">
                <h2>Biblioteca</h2>
                <a href="agregar-producto.php" class="boton-agregar">Agregar Libro +</a>
            </div>

            <section class="tarjetas-productos">
                <!-- Agregamos class="tarjeta-producto" al article para la Ronda 3 -->
                <article class="tarjeta-producto">
                    <img src="https://placehold.co/200x300" alt="Portada de La Insoportable Levedad Del Ser">
                    <div class="tarjeta-producto-info">
                        <h3>La Insoportable Levedad Del Ser</h3>
                        <h4>Autor: Milan Kundera</h4>
                        <p class="etiqueta-categoria">Categoría: Amor</p>
                        <p class="tarjeta-producto-precio">Precio: $299.00</p>
                        <a class="enlace-detalle" href="producto-detalle.php?id=1">Ver detalle</a>
                    </div>
                </article>

                <article class="tarjeta-producto">
                    <img src="https://placehold.co/200x300" alt="Portada de Extrañas">
                    <div class="tarjeta-producto-info">
                        <h3>Extrañas</h3>
                        <h4>Autor: Guillermo Arriaga</h4>
                        <p class="etiqueta-categoria">Categoría: Terror</p>
                        <p class="tarjeta-producto-precio">Precio: $499.00</p>
                        <a class="enlace-detalle" href="producto-detalle.php?id=2">Ver detalle</a>
                    </div>
                </article>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 Cesar's Bookstore. Todos los derechos Reservados.</p>
        </footer>
    </body>
</html>