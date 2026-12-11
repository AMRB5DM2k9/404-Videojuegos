<?php
//modificarAlumno.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);
print_r($_POST);

//lectura de las variables donde tiene la informacion capturada en el formulario
 $txtid_carrito=$_REQUEST['txtid_carrito'];
 $txtprecio_juego=$_REQUEST['txtprecio_juego'];
 $txtcantidad_juegos=$_REQUEST['txtcantidad_juegos'];
 $txtprecio_total=$_REQUEST['txtprecio_total'];
 $txtid_juegos=$_REQUEST['txtid_juegos'];
 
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
  $query= "UPDATE carrito_compras SET     precio_juego='$txtprecio_juego',
                                          cantidad_juegos='$txtcantidad_juegos',
                                          precio_total='$txtprecio_total',
                                          id_juegos='$txtid_juegos'
                                  WHERE   id_carrito='$txtid_carrito'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>carrito de compra modificado con exito :D</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verlistaCarrito_compras">Lista de los carritos de compras</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar el carrito de compra :c</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>
?>