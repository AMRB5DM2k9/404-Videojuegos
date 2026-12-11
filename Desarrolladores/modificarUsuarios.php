<?php
//modificarAlumno.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);
print_r($_POST);

//lectura de las variables donde tiene la informacion capturada en el formulario
 $txtid_desarrollador=$_REQUEST['txtid_desarrollador'];
 $txtnombre=$_REQUEST['txtnombre'];
 $txtedad=$_REQUEST['txtedad'];
 $txtJuegos_creados=$_REQUEST['txtJuegos_creados'];
 $txtnombre_compania=$_REQUEST['txtnombre_compania'];
 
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
  $query= "UPDATE desarrolladores SET     nombre='$txtnombre',
                                          edad='$txtedad',
                                          Juegos_creados='$txtJuegos_creados',
                                          nombre_compania='$txtnombre_compania'
                                  WHERE   id_desarrollador='$txtid_desarrollador'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Desarrollador modificado con exito :D</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verlistaDesarrolladores">Lista desarrolladores</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar el desarrollador :c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>