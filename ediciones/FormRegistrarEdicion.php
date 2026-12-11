<h2>Formulario para registrar Ediciones de Juego</h2>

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
	<form name="FormRegistrarEdicion" id="FormRegistrarEdicion" action="ediciones/AgregarEdicion.php" method="POST" enctype="multipart/form-data">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		<label>Juego*
			<input type="text" name="txtjuego" id="txtjuego" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Edicion*
			<input type="text" name="txtedicion" id="txtedicion" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Version del Juego*
			<input type="text" name="txtversion_juego" id="txtversion_juego" required /> <!--debe estar separado el required-->

		</label></br></br>

		<label>Numero de Lanzamiento*
			<input type="text" name="txtnum_lanzamiento" id="txtnum_lanzamiento" required /> <!--debe estar separado el required-->
		
		</label></br></br>

		<label>Imagen para el carrusel*
			<input type="file" name="txtimagen" id="txtimagen" accept="image/*" required />
		</label></br></br>

			<input type="submit" name="btnRegistrarEdicion" id="btnRegistrarEdicion" value="Guardar" />


</form>
</center>