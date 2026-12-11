<h2>Formulario para registrar Pedidos</h2>

<center>
<form name="FormRegistrarPedidos" id="FormRegistrarPedidos" action="Pedidos/AgregarPedidos.php" method="POST">


	<label>Fecha*
		<input type="text" name="txtFecha" id="txtFecha" required />
	</label>

	<label>Nombre de usuario*
		<input type="text" name="txtNombre_usuario" id="txtNombre_usuario" required />
	</label>

	<label>Importe*
		<input type="text" name="txtImporte" id="txtImporte" required />
	</label>

	<label>Objeto adquirido*
		<input type="text" name="txtObjeto_adquirido" id="txtObjeto_adquirido" required />
	</label>

	<label>Impuestos*
		<input type="text" name="txtimpuestos" id="txtimpuestos" required />
	</label>

	<input type="submit" name="btnRegistrarPedidos" id="btnRegistrarPedidos" value="REGISTRAR" />
</form>
</center>
