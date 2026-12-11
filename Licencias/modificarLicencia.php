<?php
//modificarEmpleado.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);


//lectura de las variables donde tiene la informacion capturada en el formulario
 $codigo_licencia=$_REQUEST['txtCodigo_licencia'];
 $juego_licencia=$_REQUEST['txtJuego_licencia'];
 $propietario_licencia=$_REQUEST['txtPropietario_licencia'];
 $empresa_licencia=$_REQUEST['txtEmpresa_licencia'];
 
 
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
  $query= "UPDATE licencias SET juego_licencia='$juego_licencia',
                                propietario_licencia='$propietario_licencia',
                                empresa_licencia='$empresa_licencia'
                              WHERE   codigo_licencia='$codigo_licencia'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Licencia modificada con exito :D</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaLicencias">Lista licencias</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el empleado";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar la licencia:c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>