<html>
    <head>
        <title>Cesar's Bookstore - Libros</title>
        <link rel="stylesheet" href="assets/css/estilos.css">
    </head>
    <body>
        <header>
            <h1>Libros</h1>
            <nav>
                <ul>
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="productos.php">Biblioteca</a></li>
                    <li><a href="contacto.php">Contacto</a></li>
                </ul>
            </nav>
        </header>

        <main>
            <h2>Biblioteca</h2>
            <a href="agregar-producto.php" class="boton-agregar">Agregar Libro +</a>
            <section class="tarjetas-productos">
                <article>
                    <img src="https://placehold.co/200X500" alt="Descripción">
                    <div class="tarjeta-producto-info">
                        <h3>La Insoportable Levedad Del Ser</h3>
                        <h4>Autor: Milan Kundera</h4>
                        <p class="etiqueta-categoria">Categoría: Amor</p>
                        <p class="tarjeta-producto-precio">Precio: $299.00</p>
                        <a class="enlace-detalle" href="producto-detalle.php?id=1">Ver detalle</a>
                    </div>
                </article>

                <article>
                    <img src="https://placehold.co/200X500" alt="Descripción">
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