
<?php
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  //print_r ($conexion);
  
  //Crear la consulta/sentencia 
  if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT id_compra, costo, fecha_compra, id_juegos_comprados   
                 FROM compras 
                 WHERE id_compra LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT id_compra, costo, fecha_compra, id_juegos_comprados FROM compras";
    }
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listaCompras = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //Los corchetes indican varios registros/renglones/espacios
			   $listaCompras[] = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_compra'=>$renglon['id_compra'],
				'costo'=>$renglon['costo'],
				'fecha_compra'=>$renglon['fecha_compra'],
				'id_juegos_comprados'=>$renglon['id_juegos_comprados'],
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
  //print_r($listaCompras);
  if($listaCompras!=0)//que existan registro
  {
	  
  }

?>


<h2>Lista de Compras</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaCompras">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaCompras)) { ?>
     <p>No se encontraron compras que coincidan con la busqueda :c</p>
  <?php } else { ?> 

<table border="1"> 
   <tr>
  	 <th>id_compras</th>
	   <th>costo</th>
  	 <th>fecha_compra</th>
  	 <th>id_juegos_comprados</th>
    <th colspan="2">Acciones</th>
  </tr>
   
   <?php //el ciclo foreach es especial para arreglos
     foreach($listaCompras AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['id_compra']?></td>
     <td><?=$campos['costo']?></td>
     <td><?=$campos['fecha_compra']?></td>
     <td><?=$campos['id_juegos_comprados']?></td>
	 <!-- $ es para separar variables en las direcciones, envio de datos visible (GET)-->
	 <td> <a href = "http://localhost/Proyecto_404/?accion=EliminarCompras&id_compra=<?=$campos['id_compra']?>"> ELIMINAR </a> </td>
	 <td> <a href="http://localhost/Proyecto_404/?accion=verFormModificarCompras&id_compra=<?=$campos['id_compra']?>"> MODIFICAR </a> </td>
   </tr>
   
   <?php
	 }//fin del foreach, NO borrar
   ?>
   </table> <?php }?>
 
 
 
 