<?php
 //Este archivo es el primero que lee todo navegardor, TODA pagina web la tiene 
 //EL NOMBRE ES CON index.php, no se cambia, no se altera ni nada.
 //Aqui se lee las variables GET
 //RECOMENDACION crear las variables php con el mismo nombre de las vaiables GET O POST
 //isset es un if que indica "si existes entonces"
 //? lado positivo del if
 // : sino el lado negativo del if , asigna un valor nulo
 
 $accion=isset($_GET['accion'])?$_GET['accion']:null;

//el punto indica concatenar, sin espacios
echo "El valor de mi variable accion es: ".$accion;

include("menu.php");
//agregar un swtich para mostrar informacion dinamica
//en cada case de lee el valor de la variable accion
switch($accion)//accion indica el archivo PHP a leer
{
	case'verListaAlumnos':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/⁮listaAlumnos.php");
	break;
	
	case'verListaEntregas':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/ListaEntregas.php");
	break;
	
	case'verListaMadera':
	//aqui se agrega el archivo PHP a desplegar
	   include("Alumnos/listaMadera.php");
	break;
	
	case'verListaProduccion':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/listaProduccion.php");
	break;
	
	case'verListaVentas':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/listaVentas.php");
	break;
	
	case'verFormAlumnos':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formRegistrarAlumno.php");
	break;
	
		case'verFormEntregas':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formRegistrarEntregas.php");
	break;
	
		case'verFormMadera':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formRegistrarMadera.php");
	break;
	
		case'verFormProduccion':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formRegistrarProduccion.php");
	break;
	
		case'verFormVentas':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formRegistrarVentas.php");
	break;
	
	case'verFormModificarAlumno':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formModificarAlumno.php");
	break;
	
	case'verFormModificarEntrega':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formModificarEntrega.php");
	break;
	
	case'verFormModificarMadera':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formModificarMadera.php");
	break;
	
	case'verFormModificarProduccion':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formModificarProduccion.php");
	break;
	
	case'verFormModificarVentas':
	//aqui se agrega el archivo PHP a desplegar
	  include("Alumnos/formModificarVentas.php");
	break;
	
	case 'EliminarAlumno':
	//aquí se agrega el archivo php a desplegar
	  include("Alumnos/eliminarAlumno.php");
	break;
	
	case 'EliminarEntrega':
	//aquí se agrega el archivo php a desplegar
	  include("Alumnos/eliminarEntregas.php");
	break;
	
	case 'EliminarMadera':
	//aquí se agrega el archivo php a desplegar
	  include("Alumnos/eliminarMadera.php");
	break;
	
	case 'EliminarProduccion':
	//aquí se agrega el archivo php a desplegar
	  include("Alumnos/eliminarProduccion.php");
	break;	
	
	case 'EliminarVentas':
	//aquí se agrega el archivo php a desplegar
	  include("Alumnos/eliminarVentas.php");
	break;
	
	    // Mostrar los resultados de la busqueda de madera
    case 'buscarMadera':
        include("Alumnos/buscarMadera.php");
    break;

    // Mostrar los detalles de un producto seleccionado
    case 'verDetalleMadera':
        include("Alumnos/detalleMadera.php");
    break;
	
	default:
	//aqui se agrega el archivo PHP a desplegar
	  include("Home.php");
	break;
}

?>
<!-- En todas las paginas web, solo hay un h1-->
<!-- TODAS LAS PAGINAS WEB DEBEN TENER ENCABEZADO (informacion de la pagina web)-->

<?php
include("pie_de_pagina.php");
?>
