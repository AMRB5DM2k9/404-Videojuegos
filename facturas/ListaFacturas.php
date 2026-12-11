
<?php

  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  //print_r ($conexion);
  
  //Crear la consulta/sentencia 
   if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT id_factura, fecha, total, subtotal, iva, descuento   
                 FROM facturas 
                 WHERE id_factura LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT id_factura, fecha, total, subtotal, iva, descuento FROM facturas";
    }
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listafacturas = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //Los corchetes indican varios registros/renglones/espacios
			   $listafacturas[] = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_factura'=>$renglon['id_factura'],
				  'fecha'=>$renglon['fecha'],
			  	'total'=>$renglon['total'],
				  'subtotal'=>$renglon['subtotal'],
          'iva'=>$renglon['iva'],
          'descuento'=>$renglon['descuento'],
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
  //print_r($listafacturas);
  if($listafacturas!=0)//que existan registro
  {
	  
  }

?>


<h2>Lista de facturas</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaFacturas">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listafacturas)) { ?>
     <p>No se encontraron facturas que coincidan con la busqueda :c</p>
  <?php } else { ?> 

<table border="1"> 
   <tr>
  	 <th>id_facturas</th>
	   <th>fecha</th>
  	 <th>total</th>
  	 <th>subtotal</th>
     <th>iva</th>
     <th>descuento</th>
     <th colspan="2">Acciones</th>
  </tr>
   
   <?php //el ciclo foreach es especial para arreglos
     foreach($listafacturas AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['id_factura']?></td>
     <td><?=$campos['fecha']?></td>
     <td><?=$campos['total']?></td>
     <td><?=$campos['subtotal']?></td>
     <td><?=$campos['iva']?></td>
     <td><?=$campos['descuento']?></td>
	 <!-- $ es para separar variables en las direcciones, envio de datos visible (GET)-->
	 <td> <a href = "http://localhost/Proyecto_404/?accion=EliminarFacturas&id_factura=<?=$campos['id_factura']?>"> ELIMINAR </a> </td>
	 <td> <a href="http://localhost/Proyecto_404/?accion=verFormModificarFacturas&id_factura=<?=$campos['id_factura']?>"> MODIFICAR </a> </td>
   </tr>
   
   <?php
	 }//fin del foreach, NO borrar
   ?>
   </table> <?php }?>
 
 
 
 