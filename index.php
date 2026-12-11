<?php
//este archivo es el primero q lee
//todo navegador
//todas la paginas web lo tienen
//el nombre es con index.php, no se cambia, ni se edita


//aqui se lee las variables GET
// RECOMENDACION crear las variables PHP con el mismo nombre de las variabesl GET o POST
//isset es in if que indica "Si existes entonces"
// ? lado positivo del if
// : sino el lado negativo del if, asigna valor nullo
$accion= isset ($_GET['accion'])? $_GET['accion']: null;

//echo "el valor de mi variable accion es: ".$accion;

//el punto indica concatenar, sin espacios


//este es un archivo que se incluye en el codigo del index
include("menu.php");


//agregar un switch para mostrar informacion dinamica
// en cada case lee el valor de la variable accion
switch ($accion)//accion indica el archivo PHP a leer
{
//_______________________________ ALUMNOS _______________________________


		case 'verListaAlumnos':
		//aqui se agrega el archivo php a desplegar
		include("Alumnos/ListaAlumnos.php");
		break;
		
		case 'EliminarAlumno':
		//aqui se agrega el archivo PHP a desplegar
		include("Alumnos/EliminarAlumno.php");
	    break;
		
		case 'verFormModificarAlumno':
		//aqui se agrega el archivo php a desplegar
		include("Alumnos/FormModificarAlumno.php");
		break;
		
		case 'verFormRegistrarAlumno':
        include("Alumnos/FormRegistrarAlumno.php");
        break;
		
		
		
	
//_______________________________ EMPLEADOS _______________________________

		case 'verListaEmpleados':
		//aqui se agrega el archivo php a desplegar
		include("Empleados/ListaEmpleados.php");
		break;

		case 'EliminarEmpleado':
		//aqui se agrega el archivo PHP a desplegar
		include("Empleados/EliminarEmpleado.php");
	    break;

		case 'verFormModificarEmpleado':
		//aqui se agrega el archivo php a desplegar
		include("Empleados/FormModificarEmpleado.php");
		break;

		case 'verFormRegistrarEmpleado':
        include("Empleados/FormRegistrarEmpleado.php");
        break;

		case 'ModificarEmpleado':
		//aqui se agrega el archivo php a desplegar
		include("Empleados/modificarEmpleado.php");
		break;

//_______________________________ PLATAFORMAS _______________________________

			case 'verListaPlataformas':
		//aqui se agrega el archivo php a desplegar
		include("Plataformas/ListaPlataformas.php");
		break;

		case 'EliminarPlataforma':
		//aqui se agrega el archivo PHP a desplegar
		include("Plataformas/EliminarPlataforma.php");
	    break;

		case 'verFormModificarPlataforma':
		//aqui se agrega el archivo php a desplegar
		include("Plataformas/FormModificarPlataforma.php");
		break;

		case 'verFormRegistrarPlataforma':
        include("Plataformas/FormRegistrarPlataforma.php");
        break;

		case 'ModificarPlataforma':
		//aqui se agrega el archivo php a desplegar
		include("Plataformas/modificarPlataforma.php");
		break;

//_______________________________ LICENCIAS _______________________________

case 'verListaLicencias':
	//aqui se agrega el archivo php a desplegar
	include("Licencias/ListaLicencias.php");
	break;

	case 'EliminarLicencia':
	//aqui se agrega el archivo PHP a desplegar
	include("Licencias/EliminarLicencia.php");
	break;

	case 'verFormModificarLicencia':
	//aqui se agrega el archivo php a desplegar
	include("Licencias/FormModificarLicencia.php");
	break;

	case 'verFormRegistrarLicencia':
	include("Licencias/FormRegistrarLicencia.php");
	break;

	case 'ModificarLicencia':
		//aqui se agrega el archivo php a desplegar
		include("Licencias/modificarLicencia.php");
		break;
//_______________________________ Departamentos _______________________________

case 'verListaDepartamentos':
	//aqui se agrega el archivo php a desplegar
	include("Departamentos/ListaDepartamentos.php");
	break;

	case 'EliminarDepartamento':
	//aqui se agrega el archivo PHP a desplegar
	include("Departamentos/EliminarDepartamento.php");
	break;

	case 'verFormModificarDepartamento':
	//aqui se agrega el archivo php a desplegar
	include("Departamentos/FormModificarDepartamento.php");
	break;

	case 'verFormRegistrarDepartamento':
	include("Departamentos/FormRegistrarDepartamento.php");
	break;

	case 'ModificarDepartamento':
		//aqui se agrega el archivo php a desplegar
		include("Departamentos/modificarDepartamento.php");
		break;

//_______________________________ Usuarios _______________________________

		case 'verlistaUsuarios':
			//aqui se agrega el archivo php a desplegar
			include("usuarios/ListaUsuarios.php");
			break;
			
			case 'verEliminarUsuarios':
			//aqui se agrega el archivo PHP a desplegar
			include("usuarios/EliminarUsuario.php");
			break;
			
			case 'verFormModificarUsuario':
			//aqui se agrega el archivo php a desplegar
			include("usuarios/FormModificarUsuario.php");
			break;
			
			case 'verFormRegistrarUsuario':
			include("usuarios/FormRegistrarUsuario.php");
			break;
	
			//_______________________________ Metodos de pago _______________________________

				case 'verlistaMetodosPago':
				//aqui se agrega el archivo php a desplegar
				include("metodos_depago/ListaMetodoPago.php");
				break;
				
				case 'verEliminarMetodoPago':
				//aqui se agrega el archivo PHP a desplegar
				include("metodos_depago/EliminarMetodoPago.php");
				break;
				
				case 'verFormModificarMetodoPago':
				//aqui se agrega el archivo php a desplegar
				include("metodos_depago/FormModificarMetodoPago.php");
				break;
				
				case 'verFormRegistrarMetodoPago':
				include("metodos_depago/FormRegistrarMetodoPago.php");
				break;
	
				//_______________________________ Carrito compras _______________________________

					case 'verlistaCarrito_compras':
					//aqui se agrega el archivo php a desplegar
					include("Carrito_compras/ListaCarritoCompras.php");
					break;
				
					case 'verEliminarCarrito_compras':
					//aqui se agrega el archivo PHP a desplegar
					include("Carrito_compras/EliminarCarritoCompras.php");
					break;
				
					case 'verFormModificarCarrito_compras':
					//aqui se agrega el archivo php a desplegar
					include("Carrito_compras/FormModificarCarritoCompras.php");
					break;
				
					case 'verFormRegistrarCarrito_compras':
					include("Carrito_compras/FormRegistrarCarritoCompras.php");
					break;
//_______________________________ Desarrolladores _______________________________

						case 'verlistaDesarrolladores':
						//aqui se agrega el archivo php a desplegar
						include("Desarrolladores/ListaDesarrolladores.php");
						break;
				
						case 'verEliminarDesarrolladores':
						//aqui se agrega el archivo PHP a desplegar
						include("Desarrolladores/EliminarDesarrollador.php");
						break;
				
						case 'verFormModificarDesarrolladores':
						//aqui se agrega el archivo php a desplegar
						include("Desarrolladores/FormModificarDesarrolladores.php");
						break;
				
						case 'verFormRegistrarDesarrolladores':
						include("Desarrolladores/FormRegistrarDesarrolladores.php");
						break;
	
//_______________________________ Compras _______________________________

case 'verListaCompras':
		//aqui se agrega el archivo php a desplegar
		include("compras/ListaCompras.php");
		break;
		
		case 'EliminarCompras':
		//aqui se agrega el archivo PHP a desplegar
		include("compras/EliminarCompras.php");
	    break;
		
		case 'ModificarCompras':
		//aqui se agrega el archivo php a desplegar
		include("compras/modificarCompras.php");
		break;
		
		case 'verFormModificarCompras':
		//aqui se agrega el archivo php a desplegar
		include("compras/FormModificarCompras.php");
		break;
		
		case 'verFormRegistrarCompra':
        include("compras/FormRegistrarCompra.php");
        break;
		
		
		
		//_______________________________ Bibliotecas _______________________________
		case 'verListaBibliotecas':
		include("bibliotecas/ListaBibliotecas.php");
		break;
		
		case 'EliminarBibliotecas':
		//aqui se agrega el archivo PHP a desplegar
		include("bibliotecas/EliminarBibliotecas.php");
	    break;
		
		case 'ModificarBibliotecas':
		//aqui se agrega el archivo php a desplegar
		include("bibliotecas/modificarBibliotecas.php");
		break;
		
		case 'verFormModificarBibliotecas':
		//aqui se agrega el archivo php a desplegar
		include("bibliotecas/FormModificarBibliotecas.php");
		break;
		
		case 'verFormRegistrarBibliotecas':
        include("bibliotecas/FormRegistrarBibliotecas.php");
        break;


		//_______________________________ Facturas _______________________________
			case 'verListaFacturas':
		include("facturas/ListaFacturas.php");
		break;
		
		case 'EliminarFacturas':
		//aqui se agrega el archivo PHP a desplegar
		include("facturas/EliminarFacturas.php");
	    break;
		
		case 'ModificarFacturas':
		//aqui se agrega el archivo php a desplegar
		include("facturas/modificarFacturas.php");
		break;
		
		case 'verFormModificarFacturas':
		//aqui se agrega el archivo php a desplegar
		include("facturas/FormModificarFacturas.php");
		break;
		
		case 'verFormRegistrarFacturas':
        include("facturas/FormRegistrarFacturas.php");
        break;


		//_______________________________ Ediciones _______________________________
			case 'verListaEdiciones':
		include("ediciones/ListaEdiciones.php");
		break;
		
		case 'EliminarEdicion':
		//aqui se agrega el archivo PHP a desplegar
		include("ediciones/EliminarEdicion.php");
	    break;
		
		case 'ModificarEdicion':
		//aqui se agrega el archivo php a desplegar
		include("ediciones/modificarEdicion.php");
		break;
		
		case 'verFormModificarEdicion':
		//aqui se agrega el archivo php a desplegar
		include("ediciones/FormModificarEdicion.php");
		break;
		
		case 'verFormRegistrarEdicion':
        include("ediciones/FormRegistrarEdicion.php");
        break;


		//_______________________________ Juegos _______________________________

case 'verListaJuegos':
		include("Juegos/ListaJuegos.php");
		break;
	case 'EliminarJuegos':
		include("Juegos/EliminarJuegos.php");
		break;
	case 'ModificarJuegos':
		include("Juegos/ModificarJuegos.php");
		break;
	case 'verFormModificarJuegos':
		include("Juegos/FormModificarJuegos.php");
		break;
	case 'verFormRegistrarJuegos':
		include("Juegos/FormRegistrarJuegos.php");
		break;

	
//_______________________________ Clasificaciones _______________________________

	case 'verListaClasificacion':
		include("Clasificaciones/ListaClasificacion.php");
		break;
	case 'EliminarClasificacion':
		include("Clasificaciones/EliminarClasificacion.php");
		break;
	case 'ModificarClasificacion':
		include("Clasificaciones/ModificarClasificacion.php");
		break;
	case 'verFormModificarClasificacion':
		include("Clasificaciones/FormModificarClasificacion.php");
		break;
	case 'verFormRegistrarClasificacion':
		include("Clasificaciones/FormRegistrarClasificacion.php");
		break;


		//_______________________________ Generos _______________________________

	case 'verListaGeneros':
		include("Generos/ListaGeneros.php");
		break;
	case 'EliminarGeneros':
		include("Generos/EliminarGeneros.php");
		break;
	case 'ModificarGeneros':
		include("Generos/ModificarGeneros.php");
		break;
	case 'verFormModificarGeneros':
		include("Generos/FormModificarGeneros.php");
		break;
	case 'verFormRegistrarGeneros':
		include("Generos/FormRegistrarGeneros.php");
		break;


		//_______________________________ Pedidos _______________________________

	case 'verListaPedidos':
		include("Pedidos/ListaPedidos.php");
		break;
	case 'EliminarPedidos':
		include("Pedidos/EliminarPedidos.php");
		break;
	case 'ModificarPedidos':
		include("Pedidos/ModificarPedidos.php");
		break;
	case 'verFormModificarPedidos':
		include("Pedidos/FormModificarPedidos.php");
		break;
	case 'verFormRegistrarPedidos':
		include("Pedidos/FormRegistrarPedidos.php");
		break;




//_______________________________ DEFAULT _______________________________
    default:
			//aqui se agrega el archivo php a desplegar
			include("Home.php");
			break;
	break;
	
}
//escribir el nombre del archivo externo de forma exacta
//este es un archivo que se incluye en el codigo del index
include("pie_pagina.php");
?>
<!--En todas las paginas web solo hay un h1-->
<!--TODAS LAS PAGINAS WEB DEBEN TENER ENCABEZADO(informacion de la pagina web)-->




