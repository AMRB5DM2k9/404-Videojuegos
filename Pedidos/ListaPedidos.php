<?php
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

  if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT IDPedido,Fecha, Nombre_usuario, Importe, Objeto_adquirido, impuestos 
                 FROM pedidos 
                 WHERE IDPedido LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT IDPedido,Fecha, Nombre_usuario, Importe, Objeto_adquirido, impuestos FROM pedidos";
    }
  $listaPedidos = array();
  if($resultado = mysqli_query($conexion, $query))
  {
	  if(mysqli_num_rows($resultado)>0)
	  {
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   $listaPedidos[] = array(
			    'IDPedido'=>$renglon['IDPedido'],
				'Fecha'=>$renglon['Fecha'],
				'Importe'=>$renglon['Importe'],
				'Objeto_adquirido'=>$renglon['Objeto_adquirido'],
				'Nombre_usuario'=>$renglon['Nombre_usuario'],
				'impuestos'=>$renglon['impuestos']
			   );
		   }
	  }
  }
  else
  {	
	  echo mysqli_error($conexion);
  }
?>

<h2>Lista de Pedidos</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaPedidos">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaPedidos)) { ?>
     <p>No se encontraron pedidos que coincidan con la busqueda :c</p>
  <?php } else { ?>

<table> 
   <tr>
	 <th>ID Pedido</th>
	 <th>Fecha</th>
	 <th>Importe</th>
	 <th>Objeto adquirido</th>
	 <th>Usuario</th>
	 <th>Impuestos</th>
	 <th colspan="2">Acciones</th>
   </tr>
   
   <?php
     foreach($listaPedidos AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['IDPedido']?></td>
     <td><?=$campos['Fecha']?></td>
     <td><?=$campos['Importe']?></td>
     <td><?=$campos['Objeto_adquirido']?></td>
     <td><?=$campos['Nombre_usuario']?></td>
     <td><?=$campos['impuestos']?></td>
	 <td><a href="http://localhost/Proyecto_404/?accion=EliminarPedidos&IDPedido=<?=$campos['IDPedido']?>">Eliminar</a></td>
	 <td><a href="http://localhost/Proyecto_404/?accion=verFormModificarPedidos&IDPedido=<?=$campos['IDPedido']?>">Modificar</a></td>
   </tr>
   <?php
	 }
   ?>
</table> <?php } ?>
