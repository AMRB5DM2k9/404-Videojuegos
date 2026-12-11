<?php
//modificarAlumno.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);
print_r($_POST);

//lectura de las variables donde tiene la informacion capturada en el formulario
$txtid_juego=$_REQUEST['txtid_juego'];
$txtnombre=$_REQUEST['txtnombre'];
$txtid_clasificacion=$_REQUEST['txtid_clasificacion'];
$txtgenero=$_REQUEST['txtgenero'];
$txtdescripcion=$_REQUEST['txtdescripcion'];
$txtrequisitos_sistema=$_REQUEST['txtrequisitos_sistema'];
$txtprecio=$_REQUEST['txtprecio'];
 
 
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
  $query= "UPDATE juegos SET nombre='$txtnombre',
                              id_clasificacion='$txtid_clasificacion',
                              genero='$txtgenero',
                              descripcion='$txtdescripcion',
                              requisitos_sistema='$txtrequisitos_sistema',
                              precio='$txtprecio'
                           WHERE   id_juego='$txtid_juego'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Juego modificado con exito</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaJuegos">Lista juegos</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar el juego</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>
