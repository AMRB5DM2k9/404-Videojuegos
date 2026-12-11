<?php
$id_juego = $_GET['id_juego'];
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
$query = "SELECT id_juego, nombre, id_clasificacion, genero, descripcion, requisitos_sistema, precio FROM juegos WHERE id_juego = '$id_juego' ";

if($resultado = mysqli_query($conexion, $query))
{
	if(mysqli_num_rows($resultado)>0)
	{
		while($renglon = mysqli_fetch_assoc($resultado))
		{
			$DatosJuegos = array(
				'id_juego'=>$renglon['id_juego'],
				'nombre'=>$renglon['nombre'],
				'id_clasificacion'=>$renglon['id_clasificacion'],
				'genero'=>$renglon['genero'],
				'descripcion'=>$renglon['descripcion'],
				'requisitos_sistema'=>$renglon['requisitos_sistema'],
				'precio'=>$renglon['precio']
			);
		}
	}
}
else
{	
	echo mysqli_error($conexion);
}
?>

<form name="FormModificarJuegos" id="FormModificarJuegos" action="Juegos/ModificarJuegos.php" method="POST">
	<h2>Modificar Juego</h2>
	
	<label>ID Juego*
		<input type="text" name="txtid_juego" id="txtid_juego" value="<?=$DatosJuegos['id_juego']?>" readonly />
	</label>
	
	<label>Nombre*
		<input type="text" name="txtnombre" id="txtnombre" value="<?=$DatosJuegos['nombre']?>" required />
	</label>

	<label>ID Clasificaci&oacute;n*
		<input type="text" name="txtid_clasificacion" id="txtid_clasificacion" value="<?=$DatosJuegos['id_clasificacion']?>" required />
	</label>

	<label>G&eacute;nero*
		<input type="text" name="txtgenero" id="txtgenero" value="<?=$DatosJuegos['genero']?>" required />
	</label>

	<label>Descripci&oacute;n*
		<input type="text" name="txtdescripcion" id="txtdescripcion" value="<?=$DatosJuegos['descripcion']?>" required />
	</label>

	<label>Requisitos del sistema*
		<input type="text" name="txtrequisitos_sistema" id="txtrequisitos_sistema" value="<?=$DatosJuegos['requisitos_sistema']?>" required />
	</label>

	<label>Precio*
		<input type="text" name="txtprecio" id="txtprecio" value="<?=$DatosJuegos['precio']?>" required />
	</label>

	<input type="submit" name="btnModificarJuego" id="btnModificarJuego" value="Guardar cambios" />
</form>
