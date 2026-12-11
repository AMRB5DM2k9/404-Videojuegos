
<?php
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

  //print_r ($conexion);
  
  //Crear la consulta/sentencia 
  if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT id_biblioteca, cantidad_juegos, cantidad_contenidoExtra, cantidad_listaDeseados, cantidad_favoritos   
                 FROM bibliotecaspersonales 
                 WHERE id_biblioteca LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT id_biblioteca, cantidad_juegos, cantidad_contenidoExtra, cantidad_listaDeseados, cantidad_favoritos FROM bibliotecaspersonales";
    }
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listaBibliotecas = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //Los corchetes indican varios registros/renglones/espacios
			   $listaBibliotecas[] = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_biblioteca'=>$renglon['id_biblioteca'],
			  	'cantidad_juegos'=>$renglon['cantidad_juegos'],
			  	'cantidad_contenidoExtra'=>$renglon['cantidad_contenidoExtra'],
			  	'cantidad_listaDeseados'=>$renglon['cantidad_listaDeseados'],
          'cantidad_favoritos'=>$renglon['cantidad_favoritos'],
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
  //print_r($listaBibliotecas);
  if($listaBibliotecas!=0)//que existan registro
  {
	  
  }

?>


<h2>Lista de Bibliotecas</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaBibliotecas">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaBibliotecas)) { ?>
     <p>No se encontraron bibliotecas que coincidan con la busqueda :c</p>
  <?php } else { ?> 

<table border="1"> 
   <tr>
  	 <th>id_biblioteca</th>
	   <th>cantidad_juegos</th>
  	 <th>cantidad_contenidoExtra</th>
  	 <th>cantidad_listaDeseados</th>
     <th>cantidad_favoritos</th>
     <th colspan="2">Acciones</th>
  </tr>
   
   <?php //el ciclo foreach es especial para arreglos
     foreach($listaBibliotecas AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['id_biblioteca']?></td>
     <td><?=$campos['cantidad_juegos']?></td>
     <td><?=$campos['cantidad_contenidoExtra']?></td>
     <td><?=$campos['cantidad_listaDeseados']?></td>
     <td><?=$campos['cantidad_favoritos']?></td>
	 <!-- $ es para separar variables en las direcciones, envio de datos visible (GET)-->
	 <td> <a href = "http://localhost/Proyecto_404/?accion=EliminarBibliotecas&id_biblioteca=<?=$campos['id_biblioteca']?>"> ELIMINAR </a> </td>
	 <td> <a href="http://localhost/Proyecto_404/?accion=verFormModificarBibliotecas&id_biblioteca=<?=$campos['id_biblioteca']?>"> MODIFICAR </a> </td>
   </tr>
   
   <?php
	 }//fin del foreach, NO borrar
   ?>
 </table> <?php }?>
 
 
 