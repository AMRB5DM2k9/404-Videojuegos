<?php
//modificarAlumno.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);
print_r($_POST);

//lectura de las variables donde tiene la informacion capturada en el formulario
 $txtid_factura=$_REQUEST['txtid_factura'];
 $txtfecha=$_REQUEST['txtfecha'];
 $txttotal=$_REQUEST['txttotal'];
 $txtsubtotal=$_REQUEST['txtsubtotal'];
 $txtiva=$_REQUEST['txtiva'];
 $txtdescuento=$_REQUEST['txtdescuento'];

 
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
  $query= "UPDATE facturas SET fecha='$txtfecha',
                              total='$txttotal',
                              subtotal='$txtsubtotal',
                              iva='$txtiva',
                              descuento='$txtdescuento'

                        WHERE id_factura='$txtid_factura'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) ) 
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>Factura modificada con exito :D</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaFacturas">Lista alumnos</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar la factura :c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>
?>