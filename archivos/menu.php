<!DOCTYPE html>

<html lang="es">

    <!-- estos son los metadatos de la pag web -->
    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <meta name="description" content="pagina web para mostrar la información de los productos">
        <meta name="author" content="Jennifer Peñaloza">
        <meta name="keyword" content="pallets, tarimas, JANESCA, madera">

        <!-- agregar favicon -->
        <link rel="icon" href="favicon.ico?v=2" type="image/x-icon">

        <!-- TIPOGRAFIA PARA LOS TEXTOS -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- ARCHIVOS CSS -->
        <link rel="stylesheet" href="estilos/miEstilo.css">
        <link rel="stylesheet" href="estilos/tabla.css">
        <link rel="stylesheet" href="estilos/menu.css">
        <link rel="stylesheet" href="estilos/formulario.css">

        <!-- TIPOGRAFIA PLAYBALL PARA LOS TITULOS -->
        <style>
            @font-face {
                font-family: 'Playball';
                src: url('estilos/fonts/Playball-Regular.ttf') format('truetype');
                font-weight: normal;
                font-style: normal;
            }

            h1, h2, h3 {
                font-family: 'Playball', cursive;
            }
        </style>

        <!-- TITULO DE LA PAGINA -->
        <title>JANESCA PALLETS</title>

    </head>

    <body>

        <!-- ENCABEZADO DE LA PAGINA -->

        <h1>~ JANESCA PALLETS ~</h1>

        <h2>Peñaloza Cisneros Jennifer Adela</h2>

        <p>Clase de construye paginas web 5DM</p>

        <h2>Men&uacute Pallets</h2>

        <!-- MENU PRINCIPAL -->

        <div id="menu">

            <ul>

                <li><a href="index.php">Inicio</a></li>

                <li>Pr&aacute;cticas
                    <ul>
                        <li><a target="_blank" href="http://localhost/archivos/practicas/TareaPracticaUno.php">Pr&aacute;ctica 1</a></li>
                        <li><a target="_blank" href="http://localhost/archivos/practicas/practica2.php">Pr&aacute;ctica 2</a></li>
                        <li><a target="_blank" href="http://localhost/archivos/practicas/index.php">Pr&aacute;ctica 3</a></li>
                    </ul>
                </li>

                <li>Alumnos
                    <ul>
                        <li><a href="http://localhost/archivos/?accion=verListaAlumnos">Lista Alumnos</a></li>
                        <li><a href="http://localhost/archivos/?accion=verFormAlumnos">Formulario registrar alumnos</a></li>
                    </ul>
                </li>

                <li>Entregas
                    <ul>
                        <li><a href="http://localhost/archivos/?accion=verListaEntregas">Lista Entregas</a></li>
                        <li><a href="http://localhost/archivos/?accion=verFormEntregas">Formulario registrar Entregas</a></li>
                    </ul>
                </li>

                <li>Madera
                    <ul>
                        <li><a href="http://localhost/archivos/?accion=verListaMadera">Lista Madera</a></li>
                        <li><a href="http://localhost/archivos/?accion=verFormMadera">Formulario registrar madera</a></li>
                    </ul>
                </li>

                <li>Producci&oacute;n
                    <ul>
                        <li><a href="http://localhost/archivos/?accion=verListaProduccion">Lista Producci&oacute;n</a></li>
                        <li><a href="http://localhost/archivos/?accion=verFormProduccion">Formulario registrar Producci&oacute;n</a></li>
                    </ul>
                </li>

                <li>Ventas
                    <ul>
                        <li><a href="http://localhost/archivos/?accion=verListaVentas">Lista Ventas</a></li>
                        <li><a href="http://localhost/archivos/?accion=verFormVentas">Formulario registrar Ventas</a></li>
                    </ul>
                </li>

                <li>Nuestra Historia
                    <ul>
                        <li><a target="_blank" href="http://localhost/archivos/nuestraHistoria.php">M&aacute;s de JANESCA</a></li>
                    </ul>
                </li>

            </ul>
	    </div>

        <!-- BARRA DE BUSQUEDA DE PRODUCTOS -->

        <div class="contenedor-busqueda">

            <!-- Formulario que enviara el texto de busqueda a index.php -->
            <form action="index.php" method="GET" class="form-busqueda">

                <!-- Indica que se ejecutara la accion buscarMadera -->
                <input type="hidden" name="accion" value="buscarMadera">

                <!-- Campo donde el usuario escribe el producto que desea buscar -->
                <input
                    type="text"
                    name="q"
                    placeholder="Buscar en todas las tablas..."
                    required
                >

                <!-- Boton para realizar la busqueda -->
                <button type="submit">Buscar</button>

            </form>

        </div>

        <!-- CONTENEDOR DEL CONTENIDO -->

        <div id="contenedor">
		