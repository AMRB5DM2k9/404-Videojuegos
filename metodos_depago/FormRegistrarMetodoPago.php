<h2>Formulario para registrar Metodos de pago</h2>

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
	<form name="FormRegistrarid_metodo_pago" id="FormRegistrarid_metodo_pago" action="metodos_depago/AgregarMetodoPago.php" method="POST">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->

		<label>nombre*
			<input type="text" name="txtnombre" id="txtnombre" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>tipo*
			<input type="text" name="txttipo" id="txttipo" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>descripcion*
			<input type="text" name="txtdescripcion" id="txtdescripcion" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>estado*
			<input type="text" name="txtestado" id="txtestado" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<input type="submit" name="btnRegistrarMetodoPago" id="btnRegistrarMetodoPago" value="Guardar" />

</form>
</center>