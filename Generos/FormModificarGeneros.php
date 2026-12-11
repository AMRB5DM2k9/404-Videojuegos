<?php
$IDGenero = $_GET['IDGenero'];
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
$query = "SELECT IDGenero, Nombre, Edad_Minima, Letra, Descripcion FROM generos WHERE IDGenero = '$IDGenero' ";

if($resultado = mysqli_query($conexion, $query))
{
	if(mysqli_num_rows($resultado)>0)
	{
		while($renglon = mysqli_fetch_assoc($resultado))
		{
			$DatosGeneros = array(
				'IDGenero'=>$renglon['IDGenero'],
				'Edad_Minima'=>$renglon['Edad_Minima'],
				'Nombre'=>$renglon['Nombre'],
				'Letra'=>$renglon['Letra'],
				'Descripcion'=>$renglon['Descripcion']
			);
		}
	}
}
else
{	
	echo mysqli_error($conexion);
}
?>

<form name="FormModificarGeneros" id="FormModificarGeneros" action="Generos/ModificarGeneros.php" method="POST">
	<h2>Modificar G&eacute;nero</h2>
	
	<label>ID G&eacute;nero*
		<input type="text" name="txtIDGenero" id="txtIDGenero" value="<?=$DatosGeneros['IDGenero']?>" readonly />
	</label>
	
	<label>Edad M&iacute;nima*
		<input type="text" name="txtEdad_Minima" id="txtEdad_Minima" value="<?=$DatosGeneros['Edad_Minima']?>" required />
	</label>

	<label>Nombre*
		<input type="text" name="txtNombre" id="txtNombre" value="<?=$DatosGeneros['Nombre']?>" required />
	</label>

	<label>Letra*
		<input type="text" name="txtLetra" id="txtLetra" value="<?=$DatosGeneros['Letra']?>" required />
	</label>

	<label>Descripci&oacute;n*
		<input type="text" name="txtDescripcion" id="txtDescripcion" value="<?=$DatosGeneros['Descripcion']?>" required />
	</label>

	<input type="submit" name="btnModificarGeneros" id="btnModificarGeneros" value="Guardar cambios" />
</form>
