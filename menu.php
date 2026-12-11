<!--en toda pagina web se debe agregar los metadatos-->
<!DOCTYPE html>
<html><!--esta etiqueta es donde se despliega TODA LA INFORMACION-->

	<!--estos son los meta datos de la pagina web-->
	<head><!--ENCABEZADO, contiene la info de la pag web-->
	     <meta charset="UTF-8"><!--identificar el estilo de escritura-->
		 <meta name="description" content="Nuestra tienda virtual de vidojuegos"><!--de que trata la pag web-->
		 <meta name ="author" content="Alan Mauricio Armenta Carrillo"><!--nombre del autor-->
		 <meta name ="keyword" content="videojuegos, video, juegos, tienda, licenicas, virtual, steam, xbox, microsoft"><!--nombre del autor-->
		 
		 <!--agregar favicon-->
		 <!--en href se escribe la ruta donde esta guardado el favicon-->
			<link rel="icon" href="favicon.ico" type="image/x-icon"/>
            <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
			
			
			
			<!--este es el titulo de la pag web-->
			<title>404 Videojuegos</title>
			
			<!--agregar diseño, tipografia                     estilos es una carpeta donde se guardan todos los diseños-->
			<link rel="stylesheet" type="text/css" href="estilos/menuEstilos.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/formulario.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/login.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/miEstilo.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/productos.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/tabla.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/tablaAdmin.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/menu.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/botones.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/piedepagina.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/gerente.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/home.css"/>
			<link rel="stylesheet" type="text/css" href="estilos/carrusel.css"/>

			

		 
		 
	</head>
	<body><!--etiqueta que muestra TODO el contenido de la pagina-->
	
	<!--mostrar listas hay dos tipos-->
	<!--listas ordenadas, son donde aparecen numeros-->
	<!--listas  no ordenadas, solo aparece un punto-->
	
	
		<h1>404 Videojuegos - Admin</h1>

		
	

<div class="fila-buscador">
    <img src="imagen_piedepagina.png" alt="Logo" class="img-izquierda-buscador">

    <form id="formBuscador" action="index.php" method="GET">
        <select name="accion" required>
            <!-- ________________ Alan ______________  -->
            <option value="verlistaUsuarios" <?= ($accion == 'verlistaUsuarios') ? 'selected' : '' ?>>Usuarios</option>
            <option value="verlistaDesarrolladores" <?= ($accion == 'verlistaDesarrolladores') ? 'selected' : '' ?>>Desarrolladores</option>
            <option value="verlistaCarrito_compras" <?= ($accion == 'verlistaCarrito_compras') ? 'selected' : '' ?>>Carrito de Compras</option>
            <option value="verlistaMetodosPago" <?= ($accion == 'verlistaMetodosPago') ? 'selected' : '' ?>>M&eacute;todos de Pago</option>

            <!-- ________________ Arian ______________  -->
            <option value="verListaDepartamentos" <?= ($accion == 'verListaDepartamentos') ? 'selected' : '' ?>>Departamentos</option>
            <option value="verListaLicencias" <?= ($accion == 'verListaLicencias') ? 'selected' : '' ?>>Licencias</option>
            <option value="verListaPlataformas" <?= ($accion == 'verListaPlataformas') ? 'selected' : '' ?>>Plataformas</option>
            <option value="verListaEmpleados" <?= ($accion == 'verListaEmpleados') ? 'selected' : '' ?>>Empleados</option>

            <!-- ________________ Freddie ______________  -->
            <option value="verListaCompras" <?= ($accion == 'verListaCompras') ? 'selected' : '' ?>>Compras</option>
            <option value="verListaBibliotecas" <?= ($accion == 'verListaBibliotecas') ? 'selected' : '' ?>>Bibliotecas</option>
            <option value="verListaFacturas" <?= ($accion == 'verListaFacturas') ? 'selected' : '' ?>>Facturas</option>
            <option value="verListaEdiciones" <?= ($accion == 'verListaEdiciones') ? 'selected' : '' ?>>Ediciones</option>

            <!--__________________ Armenta ______________ -->
            <option value="verListaJuegos" <?= ($accion == 'verListaJuegos') ? 'selected' : '' ?>>Juegos</option>
            <option value="verListaClasificacion" <?= ($accion == 'verListaClasificacion') ? 'selected' : '' ?>>Clasificaciones</option>
            <option value="verListaGeneros" <?= ($accion == 'verListaGeneros') ? 'selected' : '' ?>>G&eacute;neros</option>
            <option value="verListaPedidos" <?= ($accion == 'verListaPedidos') ? 'selected' : '' ?>>Pedidos</option>
        </select>

        <input type="text" name="buscar" placeholder="Ingrese el dato a buscar" value="<?= isset($_GET['buscar']) ? htmlspecialchars($_GET['buscar']) : '' ?>">
        <input type="submit" value="Buscar">
    </form>
</div>

<div class="zona-menus">
    <div id="menu">
        <ul>
            <li><a href="http://localhost/Proyecto_404/">Inicio</a></li>
            <li>Empleados
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaEmpleados">Lista empleados</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarEmpleado">Registrar empleados</a></li>
                </ul>
            </li>
            <li>Plataformas
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaPlataformas">Lista Plataformas</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarPlataforma">Registrar Plataformas</a></li>
                </ul>
            </li>
            <li>Licencias
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaLicencias">Lista Licencias</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarLicencia">Registrar Licencias</a></li>
                </ul>
            </li>
            <li>Departamentos
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaDepartamentos">Lista Departamentos</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarDepartamento">Registrar Departamento</a></li>
                </ul>
            </li>
            <li>Usuarios
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verlistaUsuarios">Lista Usuarios</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarUsuario">Registrar Usuario</a></li>
                </ul>
            </li>
            <li>Carrito de compras
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verlistaCarrito_compras">Lista Carrito</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarCarrito_compras">Registrar Carrito</a></li>
                </ul>
            </li>
            <li>Desarrolladores
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verlistaDesarrolladores">Lista Desarrolladores</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarDesarrolladores">Registrar Desarrollador</a></li>
                </ul>
            </li>
            <li>M&eacute;todos de Pago
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verlistaMetodosPago">Lista M&eacute;todos</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarMetodoPago">Registrar M&eacute;todo</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <div id="menu">
        <ul>
            <li>Compras
                <ul> 
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaCompras">Lista Compras</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarCompra">Registrar Compra</a></li>
                </ul>
            </li>
            <li>Bibliotecas 
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaBibliotecas">Lista Bibliotecas</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarBibliotecas">Registrar Bibliotecas</a></li>
                </ul>
            </li>
            <li>Facturas
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaFacturas">Lista Facturas</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarFacturas">Registrar Facturas</a></li>
                </ul>
            </li>
            <li>Ediciones 
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaEdiciones">Lista Ediciones de Juego</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarEdicion">Registrar Ediciones de Juego</a></li>
                </ul>
            </li>
            <li>Juegos
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaJuegos">Lista juegos</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarJuegos">Registrar juego</a></li>
                </ul>
            </li>
            <li>Clasificaciones
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaClasificacion">Lista clasificaciones</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarClasificacion">Registrar clasificaci&oacute;n</a></li>
                </ul>
            </li>
            <li>G&eacute;neros
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaGeneros">Lista g&eacute;neros</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarGeneros">Registrar g&eacute;nero</a></li>
                </ul>
            </li>
            <li>Pedidos
                <ul>
                    <li><a href="http://localhost/Proyecto_404/?accion=verListaPedidos">Lista pedidos</a></li>
                    <li><a href="http://localhost/Proyecto_404/?accion=verFormRegistrarPedidos">Registrar pedido</a></li>
                </ul>
            </li>
        </ul>
    </div>
</div>
		
<!--Aqui es donde termina el contenido de TODA  la pagina web-->











