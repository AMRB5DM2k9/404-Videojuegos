<h2>Formulario para registrar Facturas</h2>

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
	<form name="FormRegistrarFacturas" id="FormRegistrarFacturas" action="facturas/AgregarFacturas.php" method="POST">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		<label>Fecha*
			<input type="text" name="txtfecha" id="txtfecha" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Total*
			<input type="text" name="txttotal" id="txttotal" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Subtotal*
			<input type="text" name="txtsubtotal" id="txtsubtotal" required /> <!--debe estar separado el required-->

		</label></br></br>

		<label>IVA*
			<input type="text" name="txtiva" id="txtiva" required /> <!--debe estar separado el required-->
		
		</label></br></br>

		<label>Descuento*
			<input type="text" name="txtdescuento" id="txtdescuento" required /> <!--debe estar separado el required-->

</label><br><br>
			<input type="submit" name="btnRegistrarFactura" id="btnRegistrarFactura" value="Guardar" />
			</label><br><br>


</form>
</center>