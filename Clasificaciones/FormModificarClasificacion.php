<?php
$id_clasificacion = $_GET['id_clasificacion'];
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
$query = "SELECT id_clasificacion, letra_clasificacion, edad_minima FROM clasificaciones_edad WHERE id_clasificacion = '$id_clasificacion' ";

if($resultado = mysqli_query($conexion, $query))
{
	if(mysqli_num_rows($resultado)>0)
	{
		while($renglon = mysqli_fetch_assoc($resultado))
		{
			$DatosClasificaciones = array(
				'id_clasificacion'=>$renglon['id_clasificacion'],
				'letra_clasificacion'=>$renglon['letra_clasificacion'],
				'edad_minima'=>$renglon['edad_minima']
			);
		}
	}
}
else
{	
	echo mysqli_error($conexion);
}
?>

<form name="FormModificarClasificacion" id="FormModificarClasificacion" action="Clasificaciones/ModificarClasificacion.php" method="POST">
	<h2>Modificar Clasificaci&oacute;n</h2>
	
	<label>ID Clasificaci&oacute;n*
		<input type="text" name="txtid_clasificacion" id="txtid_clasificacion" value="<?=$DatosClasificaciones['id_clasificacion']?>" readonly />
	</label>
	
	<label>Letra Clasificaci&oacute;n*
		<input type="text" name="txtletra_clasificacion" id="txtletra_clasificacion" value="<?=$DatosClasificaciones['letra_clasificacion']?>" required />
	</label>

	<label>Edad M&iacute;nima*
		<input type="text" name="txtedad_minima" id="txtedad_minima" value="<?=$DatosClasificaciones['edad_minima']?>" required />
	</label>

	<input type="submit" name="btnModificarClasificacion" id="btnModificarClasificacion" value="Guardar cambios" />
</form>
