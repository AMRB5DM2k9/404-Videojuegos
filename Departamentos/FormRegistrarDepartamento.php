<h2>Formulario para registrar Licencias</h2>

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
<form name="FormRegistrarDepartamento" id="FormRegistrarDepartamento" action="Departamentos/AgregarDepartamento.php" method="POST">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
	
		<label>Codigo Departamento*
			<input type="text" name="txt_CodigoDepartamento" id="txt_CodigoDepartamento" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Nombre Departamento*
			<input type="text" name="txt_NombreDepartamento" id="txt_NombreDepartamento" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Encargado departamento*
			<input type="text" name="txt_EncargadoDepartamento" id="txt_EncargadoDepartamento" required /> <!--debe estar separado el required-->
	
		</label></br></br>

		<label>Estado*
			<input type="text" name="txt_EstadoDepartamento" id="txt_EstadoDepartamento" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		
		</label></br></br>
	
		<input type="submit" name="btnRegistrarDepartamento" id="btnRegistrarDepartamento" value="Guardar" />



</form>
</center>