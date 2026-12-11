	<?php

		$conexion = new mysqli('localhost','root','','basededatos_404');

		$IDPedido = (int) $_GET['IDPedido'];

		$query = "DELETE FROM pedidos WHERE IDPedido = $IDPedido";

		if(mysqli_query($conexion,$query))
			{
				?>
    <h2>Pedido eliminado con &eacute;xito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaPedidos" id="Eliminarboton">Lista pedidos</a>
       </div>
<?php
			}
		else
			{
				echo mysqli_error($conexion);
			}
	?>