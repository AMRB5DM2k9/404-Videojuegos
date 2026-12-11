<h2>Formulario para registrar Juegos</h2>

<center>
<form name="FormRegistrarJuegos" id="FormRegistrarJuegos" action="Juegos/AgregarJuegos.php" method="POST">
	
	
	<label>Nombre*
		<input type="text" name="txtnombre" id="txtnombre" required />
	</label>

	<label>ID Clasificaci&oacute;n*
		<input type="text" name="txtid_clasificacion" id="txtid_clasificacion" required />
	</label>

	<label>G&eacute;nero*
		<input type="text" name="txtgenero" id="txtgenero" required />
	</label>

	<label>Descripci&oacute;n*
		<input type="text" name="txtdescripcion" id="txtdescripcion" required />
	</label>

	<label>Requisitos del sistema*
		<input type="text" name="txtrequisitos_sistema" id="txtrequisitos_sistema" required />
	</label>

	<label>Precio*
		<input type="text" name="txtprecio" id="txtprecio" required />
	</label>

	<input type="submit" name="btnRegistrarJuegos" id="btnRegistrarJuegos" value="REGISTRAR" />
</form>
</center>
