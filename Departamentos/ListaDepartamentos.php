<?php
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
 
  
  //Crear la consulta/sentencia 
 if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT codigo_departamento,nombre_departamento,encargado_departamento,estado 
                 FROM departamentos 
                 WHERE nombre_departamento LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT codigo_departamento,nombre_departamento,encargado_departamento,estado FROM departamentos";
    }
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  $listaDepartamentos = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //Los corchetes indican varios registros/renglones/espacios
			   $listaDepartamentos[] = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'codigo_departamento'=>$renglon['codigo_departamento'],
				'nombre_departamento'=>$renglon['nombre_departamento'],
				'encargado_departamento'=>$renglon['encargado_departamento'],
				'estado'=>$renglon['estado']
				 //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
 
  if($listaDepartamentos!=0)//que existan registro
  {
	  
  }

?>


<h2>Lista de Departamentos</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaDepartamentos">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaDepartamentos)) { ?>
     <p>No se encontraron departamentos que coincidan con la busqueda :c</p>
  <?php } else { ?> 

<table border="1"> 
   <tr>
	 <th>codigo_departamento</th>
	 <th>nombre_departamento</th>
	 <th>encargado_departamento</th>
	 <th>estado</th>
    <th colspan="2">Acciones</th>
   </tr>
   
   <?php //el ciclo foreach es especial para arreglos
     foreach($listaDepartamentos AS $campos)
	 {
   ?>
   <tr>
     <td><?=$campos['codigo_departamento']?></td>
     <td><?=$campos['nombre_departamento']?></td>
     <td><?=$campos['encargado_departamento']?></td>
     <td><?=$campos['estado']?></td>
     
	 <!-- $ es para separar variables en las direcciones, envio de datos visible (GET)-->
	 <td> <a href = "http://localhost/Proyecto_404/?accion=EliminarDepartamento&codigo_departamento=<?=$campos['codigo_departamento']?>"> ELIMINAR </a> </td>
	 <td> <a href="http://localhost/Proyecto_404/?accion=verFormModificarDepartamento&codigo_departamento=<?=$campos['codigo_departamento']?>"> MODIFICAR </a> </td>
   </tr>
   
   <?php
	 }//fin del foreach, NO borrar
   ?>
 </table> <?php } ?>
 
 

 
 
 
 
 <?php

