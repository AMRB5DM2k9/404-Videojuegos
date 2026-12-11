<?php

//Establecer la conexion con la base de datos
//Crea la conexion a la base de datos con una libreria

/* Requisitos:
  1. descripcion del servidor.
  2. descripcion de usuario de acceso a la Base de datos.
  3. Contrasena para el acceso a; a Base de datos.
  4. descripcion de la base de datos.
  5. La libreria para establecer la conexion.
*/
  
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
 // print_r ($conexion);
  
  //Crear la consulta/sentencia 
      if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
        $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
       $query = "SELECT id_metodo_pago, nombre, tipo, descripcion, estado 
                  FROM metodos_depago 
                  WHERE nombre LIKE '%$busqueda%' 
                    OR tipo LIKE '%$busqueda%' 
                     OR estado LIKE '%$busqueda%'";
    } else {
       $query = "SELECT id_metodo_pago, nombre, tipo, descripcion, estado FROM metodos_depago";
    }
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $ListaMetodosPago = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //Los corchetes indican varios registros/renglones/espacios
			   $ListaMetodosPago[] = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_metodo_pago'=>$renglon['id_metodo_pago'],
			  	'nombre'=>$renglon['nombre'],
			  	'tipo'=>$renglon['tipo'],
			  	'descripcion'=>$renglon['descripcion'],
		  		'estado'=>$renglon['estado'] //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
 // print_r($ListaMetodosPago);
  if($ListaMetodosPago!=0)//que existan registro
  {
	  
  }

?>


<h2>Lista de metodos_depago</h2>
  <?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
     <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
         <a href="http://localhost/Proyecto_404/?accion=verlistaMetodosPago">Volver a la lista completa</a>
     </p>
  <?php } ?>

  <?php if (empty($ListaMetodosPago)) { ?> //empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido
      <p>No se encontraron metodos de pago que coincidan con la busqueda :c</p>
  <?php } else { ?> 

<table border="1"> 
   <tr>
	 <th>Id de los metodos de pago</th>
	 <th>Nombre</th>
	 <th>Tipo</th>
	 <th>Descripcion</th>
	 <th>Estado</th>
   <th colspan="2">Acciones</th>
   </tr>
   
   <?php //el ciclo foreach es especial para arreglos
     foreach($ListaMetodosPago AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['id_metodo_pago']?></td>
     <td><?=$campos['nombre']?></td>
     <td><?=$campos['tipo']?></td>
     <td><?=$campos['descripcion']?></td>
     <td><?=$campos['estado']?></td>
	 <!-- $ es para separar variables en las direcciones, envio de datos visible (GET)-->
	 <td> <a href = "http://localhost/Proyecto_404/?accion=verEliminarMetodoPago&id_metodo_pago=<?=$campos['id_metodo_pago']?>"> ELIMINAR </a> </td>
	 <td> <a href="http://localhost/Proyecto_404/?accion=verFormModificarMetodoPago&id_metodo_pago=<?=$campos['id_metodo_pago']?>"> MODIFICAR </a> </td>
   </tr>
   
   <?php
	 }//fin del foreach, NO borrar
   ?>
</table> <?php } ?>   