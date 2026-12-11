<h2>Formulario para registrar un carrito de compras</h2>

<!--Formulario para registrar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)Nombre del fomrulario
	2.- (id) identificador del formualrio, se recomienda escribir el mismo nombre que en el atributo Nombre
	3.- (action )accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	Nombre correcto de las tablas de una base de datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<center>
	<form name="FormregistrarCarritoCompras" id="FormregistrarCarritoCompras" action="Carrito_compras/AgregarCarritoCompras.php" method="POST">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->

		<label>precio_juego*
			<input type="text" name="txtprecio_juego" id="txtprecio_juego" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>cantidad_juegos*
			<input type="text" name="txtcantidad_juegos" id="txtcantidad_juegos" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>precio_total*
			<input type="text" name="txtprecio_total" id="txtprecio_total" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>id_juegos*
			<input type="text" name="txtid_juegos" id="txtid_juegos" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<input type="submit" name="btnRegistrarCarritoCompras" id="btnRegistrarCarritoCompras" value="Guardar" />


</form>
</center>