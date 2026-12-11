<?php
//modificarAlumno.php codigo para actualizar la informacionde UN REGISTRO

//HAY 2 FORMAS de leer/visualizar la informacion capturada en el formulario
//print_r($_REQUEST);
print_r($_POST);

//lectura de las variables donde tiene la informacion capturada en el formulario
$txtIDPedido=$_REQUEST['txtIDPedido'];
$txtFecha=$_REQUEST['txtFecha'];
 $txtNombre_usuario=$_REQUEST['txtNombre_usuario'];
 $txtImporte=$_REQUEST['txtImporte'];
 $txtObjeto_adquirido=$_REQUEST['txtObjeto_adquirido'];
 $txtimpuestos=$_REQUEST['txtimpuestos'];
 
 
   //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  print_r ($conexion);
  
  //sentencia de actualizar datos
  //sintaxis
  /*UPDATE  FechaTabla SET CAMPO1=VARIABLE1,
                          CAMPO2=VARIABLE2,
                          CAMPO3=VARIABLE3,
                        CAMPO4=VARIABLE4,
                        WHERE LLAVEPRIMARIA=VARIABLEPRIMARIA
						*/
  $query= "UPDATE pedidos SET Fecha='$txtFecha',
                              Nombre_usuario='$txtNombre_usuario',
                              Importe='$txtImporte',
                              Objeto_adquirido='$txtObjeto_adquirido',
                              impuestos='$txtimpuestos'
                           WHERE   IDPedido='$txtIDPedido'
                                         ";
  //verificar si hubo algun error
  if($resultado=mysqli_query($conexion,$query) )
	{
	  //si todo salio bien se ejecuta la sentencia y se guardan los datos
	
?>	  
	  
	  <h2>pedido modificado con exito</h2>
	  <li> <a href="http://localhost/Proyecto_404/?accion=verListaPedidos">Lista pedidos</a> </li>
	  
<?php	  
	}
	else
   {
		  //mostrar mensaje de error
		  //echo "Error al registrar el alumno";
		  //echo exit(mysqli_error($conexion));// muestra el tipo de error
		
		 echo exit (mysqli_error($conexion) );
    
?>	  
        <h2>Error al modificar el pedido</h2>		
		<?php
echo "<h2>Error: " . mysqli_error($conexion) . "</h2>";
?>

<?php 
   }
?>
