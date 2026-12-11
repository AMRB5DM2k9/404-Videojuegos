<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_carrito = $_GET['id_carrito'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
 // print_r ($conexion);
  
  //Crear la consulta/sentencia 
  $query = "SELECT id_carrito,precio_juego,cantidad_juegos,precio_total,id_juegos FROM carrito_compras WHERE id_carrito = '$id_carrito' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion, $query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listacarrito_compras = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosCarritoCompras = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_carrito'=>$renglon['id_carrito'],
				'precio_juego'=>$renglon['precio_juego'],
				'cantidad_juegos'=>$renglon['cantidad_juegos'],
				'precio_total'=>$renglon['precio_total'],
				'id_juegos'=>$renglon['id_juegos'] //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
 // print_r($listacarrito_compras);
?>



<h2>Formulario para MODIFICAR los carritos de compra</h2>

<!--Formulario para modificar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)precio_total del fomrulario
	2.- (id) identificador del formualrio, se recomienda escribir el mismo precio_juego que en el atributo precio_total
	3.- (action )accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	precio_total correcto de las tablas de una base de datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar alumno es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormModificarCarrito_compras" id="FormModificarCarrito_compras" action="Carrito_compras/modificarCarritoCompras.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>id_carrito*
			<input type="text" name="txtid_carrito" id="txtid_carrito" value="<?=$DatosCarritoCompras['id_carrito']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
		
		<label>precio_juego*
			<input type="text" name="txtprecio_juego" id="txtprecio_juego" value="<?=$DatosCarritoCompras['precio_juego']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>cantidad_juegos*
			<input type="text" name="txtcantidad_juegos" id="txtcantidad_juegos" value="<?=$DatosCarritoCompras['cantidad_juegos']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>precio_total*
			<input type="text" name="txtprecio_total" id="txtprecio_total" value="<?=$DatosCarritoCompras['precio_total']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>id_juegos*
			<input type="text" name="txtid_juegos" id="txtid_juegos" value="<?=$DatosCarritoCompras['id_juegos']?>" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<input type="submit" name="btnModificarCarritoCompras" id="btnModificarCarritoCompras" value="Guardar cambios" />


</form>
</center>
