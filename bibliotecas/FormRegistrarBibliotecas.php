<h2>Formulario para registrar Bibliotecas Personales</h2>

<!--Formulario para registrar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)costo del fomrulario
	2.- (id) identificador del formualrio, se recomienda escribir el mismo nombre que en el atributo costo
	3.- (action )accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	costo correcto de las tablas de una base de datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<center>

	<form name="FormRegistrarBibliotecas" id="FormRegistrarBibliotecas" action="bibliotecas/AgregarBibliotecas.php" method="POST">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
			<label>Cantidad de Juegos*
				<input type="text" name="txtcantidad_juegos" id="txtcantidad_juegos" required /> <!--debe estar separado el required-->
	
			</label></br></br>
	
			<label>Cantidad de Contenido Extra*
				<input type="text" name="txtcantidad_contenidoExtra" id="txtcantidad_contenidoExtra" required /> <!--debe estar separado el required-->
	
			</label></br></br>
	
			<label> Cantidad de la Lista de Deseados*
				<input type="text" name="txtcantidad_listaDeseados" id="txtcantidad_listaDeseados" required /> <!--debe estar separado el required-->

			</label></br></br>
	
			<label>Cantidad de Favoritos*
				<input type="text" name="txtcantidad_favoritos" id="txtcantidad_favoritos" required /> <!--debe estar separado el required-->

			</label></br></br>

		<input type="submit" name="btnRegistrarBibliotecas" id="btnRegistrarBibliotecas" value="Guardar" />

	</form>

</center>