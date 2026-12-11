<h2>Formulario para registrar Generos</h2>

<center>
<form name="FormRegistrarGeneros" id="FormRegistrarGeneros" action="Generos/AgregarGeneros.php" method="POST">

	
	<label>Nombre*
		<input type="text" name="txtNombre" id="txtNombre" required />
	</label>

	<label>Edad M&iacute;nima*
		<input type="text" name="txtEdad_Minima" id="txtEdad_Minima" required />
	</label>

	<label>Letra*
		<input type="text" name="txtLetra" id="txtLetra" required />
	</label>

	<label>Descripci&oacute;n*
		<input type="text" name="txtDescripcion" id="txtDescripcion" required />
	</label>

	<input type="submit" name="btnRegistrarGeneros" id="btnRegistrarGeneros" value="REGISTRAR" />
</form>
</center>