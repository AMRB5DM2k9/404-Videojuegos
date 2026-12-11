<?php
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

  if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT IDGenero,Edad_Minima,Letra,Nombre,Descripcion 
                 FROM generos 
                 WHERE Nombre LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT IDGenero,Edad_Minima,Letra,Nombre,Descripcion FROM generos";
    }

  $listaGeneros = array();
  if($resultado = mysqli_query($conexion, $query))
  {
	  if(mysqli_num_rows($resultado)>0)
	  {
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   $listaGeneros[] = array(
			    'IDGenero'=>$renglon['IDGenero'],
				'Nombre'=>$renglon['Nombre'],
				'Edad_Minima'=>$renglon['Edad_Minima'],
				'Letra'=>$renglon['Letra'],
				'Descripcion'=>$renglon['Descripcion']
			   );
		   }
	  }
  }
  else
  {	
	  echo mysqli_error($conexion);
  }
?>

<h2>Lista de G&eacute;neros</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaGeneros">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaGeneros)) { ?>
     <p>No se encontraron generos que coincidan con la busqueda :c</p>
  <?php } else { ?>

<table> 
   <tr>
	 <th>ID G&eacute;nero</th>
	 <th>Nombre</th>
	 <th>Edad M&iacute;nima</th>
	 <th>Letra</th>
	 <th>Descripci&oacute;n</th>
	 <th colspan="2">Acciones</th>
   </tr>
   
   <?php
     foreach($listaGeneros AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['IDGenero']?></td>
     <td><?=$campos['Nombre']?></td>
     <td><?=$campos['Edad_Minima']?></td>
     <td><?=$campos['Letra']?></td>
     <td><?=$campos['Descripcion']?></td>
	 <td><a href="http://localhost/Proyecto_404/?accion=EliminarGeneros&IDGenero=<?=$campos['IDGenero']?>">Eliminar</a></td>
	 <td><a href="http://localhost/Proyecto_404/?accion=verFormModificarGeneros&IDGenero=<?=$campos['IDGenero']?>">Modificar</a></td>
   </tr>
   <?php
	 }
   ?>
</table><?php }?>
