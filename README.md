# proyecto-cesarsbookstore

Catálogo de libros con su respectivo autor, breve descripción y precio. Proyecto de la asignatura Aplicaciones Web (E-APW-2), grupo 401.

## Vista previa

https://github.com/CesarArriaga-rgb/proyecto-cesarsbookstore

## Dominio y entidades

| Entidad del curso | Equivalente en mi proyecto |
|---|---|
| Categoria | Categoría |
| Producto | Nombre del libro  |
| Cliente / Usuario | Nombre del Autor |
| Pedido + DetallePedido | Stock |

## Estructura

    proyecto-DOMINIO/
    ├── datos/datos.json
    ├── practica-3-1/00-diagnostico.html/01-estructura-v2.html/01-estructura.html/02-listas-tablas-html/03-formulario-ointento1.html/03-formulario-inetento2.html/04-multimedia.html/05-reto-final.html
    ├── public/agregar-producto.php/contacto.php/index.php/producto-detalle.php/productos.php
        ├──assets/
            ├──css/estilos.css
    ├── .gitignore
    └── README.md

## Estado

Unidad II (front end) completa. Siguiente: Unidad III (back end en PHP).

## Bitácora U2S06

1. Si sólo tenemos el Codespace, corremos el riesgo de perder todos los datos (el avance) que tenemos de nuestro proyecto. Por otra parte, si tenemos un respaldo de nuestro repositorio (nuestro Github), podemos seguir trabajando sin problema alguno. Hasta podemos trabajar en el equipo que queramos, pues podemos acceder a él meduante la red. 
2. Como mi repositorio no estaba respaldado, no sabía que existía ése riesgo: desconocía que era necesario hacer uno mismo el respaldo y enviar cambios realizados. Pensaba que el sitio de Github lo hacía en automático. 
3. La heurística que mejor cumple mi catálogo es el Diseño estético y minimalista (número 8), ya que la interfaz presenta únicamente la información esencial para que el usuario evalúe cada artículo sin saturarlo visualmente. Por ejemplo, en cada tarjeta de mi biblioteca solo muestro cuatro datos limpios y jerarquizados: título, género, autor y precio.
Por otro lado, la heurística que peor cumple es el Reconocimiento antes que recuerdo (número 6), porque todavía no tiene un apoyo visual que facilite identificar los libros rápidamente. Esto se ve en mi interfaz al no tener configuradas las imágenes de portada de cada libro, lo que obliga al usuario a leer todos los títulos y recordar de memoria de qué obra se trata en lugar de reconocerla visualmente de un vistazo.