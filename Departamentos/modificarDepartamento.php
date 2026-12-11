<?php
//modificarEmpleado.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);


//lectura de las variables donde tiene la informacion capturada en el formulario
 $txtCodigo_departamento=$_REQUEST['txtCodigo_departamento'];
 $txtNombre_departamento=$_REQUEST['txtNombre_departamento'];
 $txtEncargado_departamento=$_REQUEST['txtEncargado_departamento'];
 $txtEstado=$_REQUEST['txtEstado'];
 
 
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
  $query= "UPDATE departamentos SET nombre_departamento='$txtNombre_departamento',
                                encargado_departamento='$txtEncargado_departamento',
                                estado='$txtEstado'
                              WHERE   codigo_departamento='$txtCodigo_departamento'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Departamento modificado con exito :)</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaDepartamentos">Lista departamentos</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el empleado";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar el departamento :c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>