<?php
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');




  $query = "SELECT id_juego, nombre, id_clasificacion, genero, descripcion, requisitos_sistema, precio FROM juegos";
$query_generos = "SELECT DISTINCT genero FROM juegos WHERE genero IS NOT NULL AND genero != '' ORDER BY genero ASC";
$res_generos = mysqli_query($conexion, $query_generos);

// 2. Capturar filtros de la URL
$genero = $_GET['genero'] ?? '';
$orden  = $_GET['orden']  ?? '';

// 3. Consulta principal
if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT id_juego, nombre, id_clasificacion, genero, descripcion, requisitos_sistema, precio  
                 FROM juegos 
                 WHERE nombre LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT id_juego, nombre, id_clasificacion, genero, descripcion, requisitos_sistema, precio FROM juegos";
    }
if ($genero != '') {
    $genero_seguro = mysqli_real_escape_string($conexion, $genero);
    $query .= " WHERE genero = '$genero_seguro'";
}

// Si el usuario eligió ordenar por precio, agregamos el ORDER BY al final
if ($orden == 'asc') {
    $query .= " ORDER BY precio ASC";
} elseif ($orden == 'desc') {
    $query .= " ORDER BY precio DESC";
}

$resultado = mysqli_query($conexion, $query);
  
  $listaJuegos = array();
  if($resultado = mysqli_query($conexion, $query))
  {
	  if(mysqli_num_rows($resultado)>0)
	  {
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   $listaJuegos[] = array(
			    'id_juego'=>$renglon['id_juego'],
				'nombre'=>$renglon['nombre'],
				'genero'=>$renglon['genero'],
				'descripcion'=>$renglon['descripcion'],
				'id_clasificacion'=>$renglon['id_clasificacion'],
				'precio'=>$renglon['precio']
			   );
		   }
	  }
  }
  else
  {	
	  echo mysqli_error($conexion);
  }
  ?>
  
<!-- Filtro de Género -->
    <form method="GET" action="" style="margin-bottom: 15px;">
        <!-- Conserva la ruta si entras desde index.php?accion=... -->
        <?php if (!empty($_GET['accion'])): ?>
            <input type="hidden" name="accion" value="<?= htmlspecialchars($_GET['accion']) ?>">
        <?php endif; ?>
        
        <!-- Conserva el orden de precio si ya estaba aplicado -->
        <?php if ($orden != ''): ?>
            <input type="hidden" name="orden" value="<?= htmlspecialchars($orden) ?>">
        <?php endif; ?>

        <label for="genero">Filtrar por género: </label>
        <select name="genero" id="genero" onchange="this.form.submit()">
            <option value="">Todos los géneros</option>
            
            <?php while ($fila_gen = mysqli_fetch_assoc($res_generos)): ?>
                <option value="<?= htmlspecialchars($fila_gen['genero']) ?>" 
                    <?= ($genero == $fila_gen['genero']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($fila_gen['genero']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>


<h2>Lista de Juegos</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaJuegos">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaJuegos)) { ?>
     <p>No se encontraron juegos que coincidan con la busqueda :c</p>
  <?php } else { ?>

<table> 
   <tr>
	 <th>ID_juego</th>
	 <th>Nombre</th>
	 <th>G&eacute;nero</th>
	 <th>Descripci&oacute;n</th>
	 <th>clasificaci&oacute;n</th>
	 <th>
    Precio 
    <a href="?accion=verListaJuegos&orden=asc">↑</a>
    <a href="?accion=verListaJuegos&orden=desc">↓</a>
     </th>
	 <th colspan="2">Acciones</th>
   </tr>
   

   
   <?php
     foreach($listaJuegos AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['id_juego']?></td>
     <td><?=$campos['nombre']?></td>
     <td><?=$campos['genero']?></td>
     <td><?=$campos['descripcion']?></td>
	 <td><?=$campos['id_clasificacion']?></td>
     <td><?=$campos['precio']?></td>
	 <td><a href="http://localhost/Proyecto_404/?accion=EliminarJuegos&id_juego=<?=$campos['id_juego']?>">Eliminar</a></td>
	 <td><a href="http://localhost/Proyecto_404/?accion=verFormModificarJuegos&id_juego=<?=$campos['id_juego']?>">Modificar</a></td>
   </tr>
   <?php
	 }
     ?>
     </table><?php }?>
   

