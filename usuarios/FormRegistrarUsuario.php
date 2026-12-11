<h2>Formulario para registrar Usuarios</h2>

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
	<form name="FormRegistrarUsuario" id="FormRegistrarUsuario" action="usuarios/AgregarUsuario.php" method="POST">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->

		<label>nombre*
			<input type="text" name="txtNombre" id="txtNombre" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>edad*
			<input type="text" name="txtEdad" id="txtEdad" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>genero*
			<input type="text" name="txtGenero" id="txtGenero" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>username*
			<input type="text" name="txtUsername" id="txtUsername" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<input type="submit" name="btnRegistrarUsuario" id="btnRegistrarUsuario" value="Guardar" />


</form>
</center>