<?php
//modificarAlumno.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);
print_r($_POST);

//lectura de las variables donde tiene la informacion capturada en el formulario
 $txtid_biblioteca=$_REQUEST['txtid_biblioteca'];
 $txtcantidad_juegos=$_REQUEST['txtcantidad_juegos'];
 $txtcantidad_contenidoExtra=$_REQUEST['txtcantidad_contenidoExtra'];
 $txtcantidad_listaDeseados=$_REQUEST['txtcantidad_listaDeseados'];
 $txtcantidad_favoritos=$_REQUEST['txtcantidad_favoritos'];

 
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
  $query= "UPDATE bibliotecaspersonales SET cantidad_juegos='$txtcantidad_juegos',
                              cantidad_contenidoExtra='$txtcantidad_contenidoExtra',
                              cantidad_listaDeseados='$txtcantidad_listaDeseados',
                              cantidad_favoritos= '$txtcantidad_favoritos'

                        WHERE id_biblioteca='$txtid_biblioteca'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query ($conexion,$query) ) 
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Alumno modificado con exito :D</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaBibliotecas">Lista alumnos</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar el alumno jeje loolololoolololo:c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>
?>