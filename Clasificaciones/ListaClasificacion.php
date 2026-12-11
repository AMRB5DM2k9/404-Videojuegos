<?php
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');



  if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT id_clasificacion,letra_clasificacion, edad_minima  
                 FROM clasificaciones_edad 
                 WHERE letra_clasificacion LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT id_clasificacion,letra_clasificacion, edad_minima FROM clasificaciones_edad";
    }
  
  $listaClasificaciones = array();
  if($resultado = mysqli_query($conexion, $query))
  {
	  if(mysqli_num_rows($resultado)>0)
	  {
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   $listaClasificaciones[] = array(
			    'id_clasificacion'=>$renglon['id_clasificacion'],
				'letra_clasificacion'=>$renglon['letra_clasificacion'],
                'edad_minima'=>$renglon['edad_minima']
			   );
		   }
	  }
  }
  else
  {	
	  echo mysqli_error($conexion);
  }
?>

<h2>Lista de Clasificaciones</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaClasificacion">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaClasificaciones)) { ?>
     <p>No se encontraron clasificaciones que coincidan con la busqueda :c</p>
  <?php } else { ?>

<table> 
   <tr>
	 <th>ID Clasificaci&oacute;n</th>
	 <th>Letra Clasificaci&oacute;n</th>
	 <th>Edad M&iacute;nima</th>
	 <th colspan="2">Acciones</th>
   </tr>
   
   <?php
     foreach($listaClasificaciones AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['id_clasificacion']?></td>
     <td><?=$campos['letra_clasificacion']?></td>
     <td><?=$campos['edad_minima']?></td>
	 <td><a href="http://localhost/Proyecto_404/?accion=EliminarClasificacion&id_clasificacion=<?=$campos['id_clasificacion']?>">Eliminar</a></td>
	 <td><a href="http://localhost/Proyecto_404/?accion=verFormModificarClasificacion&id_clasificacion=<?=$campos['id_clasificacion']?>">Modificar</a></td>
   </tr>
   <?php
	 }
   ?>
</table><?php }?>
