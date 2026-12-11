<?php

//Establecer la conexion con la base de datos
//Crea la conexion a la base de datos con una libreria

/* Requisitos:
  1. Juegos_creados del servidor.
  2. Juegos_creados de usuario de acceso a la Base de datos.
  3. Contrasena para el acceso a; a Base de datos.
  4. Juegos_creados de la base de datos.
  5. La libreria para establecer la conexion.
*/
  
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  //print_r ($conexion);
  
  //Crear la consulta/sentencia 
      if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
        $query = "SELECT id_desarrollador, nombre, edad, Juegos_creados, nombre_compania 
                  FROM desarrolladores 
                  WHERE nombre LIKE '%$busqueda%' 
                     OR nombre_compania LIKE '%$busqueda%'";
    } else {
       $query = "SELECT id_desarrollador, nombre, edad, Juegos_creados, nombre_compania FROM desarrolladores";
    }
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $ListaDesarrolladores = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //Los corchetes indican varios registros/renglones/espacios
			   $ListaDesarrolladores[] = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_desarrollador'=>$renglon['id_desarrollador'],
			  	'nombre'=>$renglon['nombre'],
			  	'edad'=>$renglon['edad'],
			  	'Juegos_creados'=>$renglon['Juegos_creados'],
		  		'nombre_compania'=>$renglon['nombre_compania'] //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
  //print_r($ListaDesarrolladores);
  if($ListaDesarrolladores!=0)//que existan registro
  {
	  
  }

?>


<h2>Lista de Desarrolladores</h2>
  <?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
     <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
         <a href="http://localhost/Proyecto_404/?accion=verlistaDesarrolladores">Volver a la lista completa</a>
     </p>
  <?php } ?>

  <?php if (empty($ListaDesarrolladores)) { ?> 
     <p>No se encontraron usuarios que coincidan con la busqueda :c</p>
  <?php } else { ?> 

<table border="1"> 
   <tr>
	 <th>Id desarrolladores</th>
	 <th>Nombre</th>
	 <th>Edad</th>
	 <th>Juegos creados</th>
  <th>Nombre de la compañia</th>
  <th colspan="2">Acciones</th>
   
   <?php //el ciclo foreach es especial para arreglos
     foreach($ListaDesarrolladores AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['id_desarrollador']?></td>
     <td><?=$campos['nombre']?></td>
     <td><?=$campos['edad']?></td>
     <td><?=$campos['Juegos_creados']?></td>
     <td><?=$campos['nombre_compania']?></td>
	 <!-- $ es para separar variables en las direcciones, envio de datos visible (GET)-->
	 <td> <a href = "http://localhost/Proyecto_404/?accion=verEliminarDesarrolladores&id_desarrollador=<?=$campos['id_desarrollador']?>"> ELIMINAR </a> </td>
	 <td> <a href=  "http://localhost/Proyecto_404/?accion=verFormModificarDesarrolladores&id_desarrollador=<?=$campos['id_desarrollador']?>"> MODIFICAR </a> </td>
   </tr>
   
   <?php
	 }//fin del foreach, NO borrar
   ?>
</table> <?php } ?>   