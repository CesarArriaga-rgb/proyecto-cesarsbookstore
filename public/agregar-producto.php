<html>
    <head>
        <title>Cesar's Bookstore - Agregar Producto</title>
    </head>
    <body>
        <header>
            <h1>Bienvenido a Cesar's Bookstore</h1>
            <nav>
                <a href="index.php">Inicio</a>
                <a href="productos.php">Biblioteca</a>
                <a href="contacto.php">Contacto</a>
            </nav>
        </header>

        <main>
            <section>
                <h2>Agregar Nuevo Libro</h2>
                <form action="#" method="post">
                    <label for="nombre">Nombre del libro</label>
                    <input type="text" name="nombre" id="nombre" required>
                    <br>
		    <label for="autor">Nombre del autor</label>
                    <input type="text" name="autor" id="autor" required>
		    <br>
                    <label for="categoria">Categoría</label>
                    <input type="text" name="categoria" id="categoria" required>
                    <br>
                    <label for="precio">Precio</label>
                    <input type="number" name="precio" id="precio" step="0.01" min="0">
                    <br>
                    <label for="stock">Stock</label>
                    <input type="number" name="stock" id="stock" min="0">

                    <button type="submit">Agregar Libro</button>
                </form>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 Cesar's Bookstore. Todos los derechos Reservados.</p>
        </footer>
    </body>
</html>