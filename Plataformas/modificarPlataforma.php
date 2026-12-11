<?php
//modificarEmpleado.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);


//lectura de las variables donde tiene la informacion capturada en el formulario
 $id_plataforma=$_REQUEST['txtId_Plataforma'];
 $tipo_plataforma=$_REQUEST['txtTipo_Plataforma'];
 $nombre_plataforma=$_REQUEST['txtNombre_Plataforma'];
 $encargado_plataforma=$_REQUEST['txtEncargado_Plataforma'];
 
 
   //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
 
  
  //sentencia de actualizar datos
  //sintaxis
  /*UPDATE  nombreTabla SET CAMPO1=VARIABLE1,
                          CAMPO2=VARIABLE2,
                          CAMPO3=VARIABLE3,
                        CAMPO4=VARIABLE4,
                        WHERE LLAVEPRIMARIA=VARIABLEPRIMARIA
						*/
  $query= "UPDATE plataformas SET tipo_plataforma='$tipo_plataforma',
                                nombre_plataforma='$nombre_plataforma',
                                encargado_plataforma='$encargado_plataforma'
                              WHERE   id_plataforma='$id_plataforma'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Plataforma modificada con exito :D</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaPlataformas">Lista plataformas</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el empleado";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar la plataforma:c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>