<?php
$IDPedido = $_GET['IDPedido'];
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
$query = "SELECT IDPedido, Fecha, Nombre_usuario, Importe, Objeto_adquirido, impuestos FROM pedidos WHERE IDPedido = '$IDPedido' ";

if($resultado = mysqli_query($conexion, $query))
{
	if(mysqli_num_rows($resultado)>0)
	{
		while($renglon = mysqli_fetch_assoc($resultado))
		{
			$DatosPedidos = array(
				'IDPedido'=>$renglon['IDPedido'],
				'Fecha'=>$renglon['Fecha'],
				'Nombre_usuario'=>$renglon['Nombre_usuario'],
				'Importe'=>$renglon['Importe'],
				'Objeto_adquirido'=>$renglon['Objeto_adquirido'],
				'impuestos'=>$renglon['impuestos']
			);
		}
	}
}
else
{	
	echo mysqli_error($conexion);
}
?>

<form name="FormModificarPedidos" id="FormModificarPedidos" action="Pedidos/ModificarPedidos.php" method="POST">
	<h2>Modificar Pedido</h2>
	
	<label>ID Pedido*
		<input type="text" name="txtIDPedido" id="txtIDPedido" value="<?=$DatosPedidos['IDPedido']?>" readonly />
	</label>
	
	<label>Fecha*
		<input type="text" name="txtFecha" id="txtFecha" value="<?=$DatosPedidos['Fecha']?>" required />
	</label>

	<label>Nombre de usuario*
		<input type="text" name="txtNombre_usuario" id="txtNombre_usuario" value="<?=$DatosPedidos['Nombre_usuario']?>" required />
	</label>

	<label>Importe*
		<input type="text" name="txtImporte" id="txtImporte" value="<?=$DatosPedidos['Importe']?>" required />
	</label>

	<label>Objeto adquirido*
		<input type="text" name="txtObjeto_adquirido" id="txtObjeto_adquirido" value="<?=$DatosPedidos['Objeto_adquirido']?>" required />
	</label>

	<label>Impuestos*
		<input type="text" name="txtimpuestos" id="txtimpuestos" value="<?=$DatosPedidos['impuestos']?>" required />
	</label>

	<input type="submit" name="btnModificarPedidos" id="btnModificarPedidos" value="Guardar cambios" />
</form>
