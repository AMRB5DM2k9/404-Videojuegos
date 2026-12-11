<h2>Formulario para registrar Compras</h2>

<center>
	<form name="FormRegistrarCompras" id="FormRegistrarCompras" action="compras/AgregarCompras.php" method="POST">
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		<label>Costo*
			<input type="text" name="txtcosto" id="txtcosto" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>Fecha de Compra*
			<input type="text" name="txtfecha_compra" id="txtfecha_compra" required /> <!--debe estar separado el required-->
	
		</label></br></br>
	
		<label>ID de Juegos Comprados*
			<input type="text" name="txtid_juegos_comprados" id="txtid_juegos_comprados" required /> <!--debe estar separado el required-->
	
			</label><br><br>
		<input type="submit" name="btnRegistrarCompra" id="btnRegistrarCompra" value="Guardar" />
		</label><br><br>


</form>
</center>