<?php
//modificarAlumno.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);
print_r($_POST);

//lectura de las variables donde tiene la informacion capturada en el formulario
 $txtid_compra=$_REQUEST['txtid_compras'];
 $txtcosto=$_REQUEST['txtcosto'];
 $txtfecha_compra=$_REQUEST['txtfecha_compra'];
 $txtid_juegos_comprados=$_REQUEST['txtid_juegos_comprados'];

 
   //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  print_r ($conexion);
  
  //sentencia de actualizar datos
  //sintaxis
  /*UPDATE  nombreTabla SET CAMPO1=VARIABLE1,
                          CAMPO2=VARIABLE2,
                          CAMPO3=VARIABLE3,
                        CAMPO4=VARIABLE4,
                        WHERE LLAVEPRIMARIA=VARIABLEPRIMARIA
						*/
  $query= "UPDATE compras SET costo='$txtcosto',
                              fecha_compra='$txtfecha_compra',
                              id_juegos_comprados='$txtid_juegos_comprados'
                        WHERE id_compra='$txtid_compra'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) ) 
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>compra modificada con exito :D</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaCompras">Lista alumnos</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar la compra :c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>
?>