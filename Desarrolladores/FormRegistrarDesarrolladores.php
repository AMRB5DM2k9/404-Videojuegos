<h2>Formulario para registrar Desarrolladores</h2>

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
	<form name="FormRegistrarDesarrolladores" id="FormRegistrarDesarrolladores" action="Desarrolladores/AgregarDesarrolladores.php" method="POST">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->

		<label>nombre*
			<input type="text" name="txtnombre" id="txtnombre" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>edad*
			<input type="text" name="txtedad" id="txtedad" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Juegos creados*
			<input type="text" name="txtJuegos_creados" id="txtJuegos_creados" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>nombre compania*
			<input type="text" name="txtnombre_compania" id="txtnombre_compania" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<input type="submit" name="btnRegistrarDesarrollador" id="btnRegistrarDesarrollador" value="Guardar" />


</form>
</center>