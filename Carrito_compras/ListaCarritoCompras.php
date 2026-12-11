<?php

//Establecer la conexion con la base de datos
//Crea la conexion a la base de datos con una libreria

/* Requisitos:
  1. precio_total del servidor.
  2. precio_total de usuario de acceso a la Base de datos.
  3. Contrasena para el acceso a; a Base de datos.
  4. precio_total de la base de datos.
  5. La libreria para establecer la conexion.
*/
  
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  //print_r ($conexion);
  
  //Crear la consulta/sentencia 
     if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
        $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
       $query = "SELECT id_carrito, precio_juego, cantidad_juegos, precio_total, id_juegos 
                 FROM carrito_compras 
                 WHERE id_carrito LIKE '%$busqueda%' 
                    OR precio_total LIKE '%$busqueda%' 
                    OR id_juegos LIKE '%$busqueda%'";
    } else {
       $query = "SELECT id_carrito, precio_juego, cantidad_juegos, precio_total, id_juegos FROM carrito_compras";
    }
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listacarrito_compras = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //Los corchetes indican varios registros/renglones/espacios
			   $listacarrito_compras[] = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_carrito'=>$renglon['id_carrito'],
			  	'precio_juego'=>$renglon['precio_juego'],
			  	'cantidad_juegos'=>$renglon['cantidad_juegos'],
			  	'precio_total'=>$renglon['precio_total'],
		  		'id_juegos'=>$renglon['id_juegos'] //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
 // print_r($listacarrito_compras);
  if($listacarrito_compras!=0)//que existan registro
  {
	  
  }

?>


<h2>Lista de los carritos de compras</h2>
  <?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaCarrito_compras">Volver a la lista completa</a>
      </p>
  <?php } ?>

  <?php if (empty($listacarrito_compras)) { ?> 
      <p>No se encontraron carritos de compras que coincidan con la busqueda :c</p>
  <?php } else { ?> 

<table border="1"> 
   <tr>
	 <th>Id del carrito de compras</th>
	 <th>Precio del juego</th>
	 <th>Cantidad de juegos</th>
	 <th>Precio total</th>
	 <th>Id de los juegos</th>
   <th colspan="2">Acciones</th>
   </tr>
   
   <?php //el ciclo foreach es especial para arreglos
     foreach($listacarrito_compras AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['id_carrito']?></td>
     <td><?=$campos['precio_juego']?></td>
     <td><?=$campos['cantidad_juegos']?></td>
     <td><?=$campos['precio_total']?></td>
     <td><?=$campos['id_juegos']?></td>
	 <!-- $ es para separar variables en las direcciones, envio de datos visible (GET)-->
	 <td> <a href ="http://localhost/Proyecto_404/?accion=verEliminarCarrito_compras&id_carrito=<?=$campos['id_carrito']?>"> ELIMINAR </a> </td>
	 <td> <a href="http://localhost/Proyecto_404/?accion=verFormModificarCarrito_compras&id_carrito=<?=$campos['id_carrito']?>"> MODIFICAR </a> </td>
   </tr>
   
   <?php
	 }//fin del foreach, NO borrar
   ?>
</table> <?php } ?>   