	<?php

		$conexion = new mysqli('localhost','root','','basededatos_404');

		$IDGenero = (int) $_GET['IDGenero'];

		$query = "DELETE FROM generos WHERE IDGenero = $IDGenero";

		if(mysqli_query($conexion,$query))
			{
				?>
    <h2>G&eacutenero eliminado con &eacute;xito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaGeneros" id="Eliminarboton">Lista g&eacuteneros</a>
       </div>
<?php
			}
		else
			{
				echo mysqli_error($conexion);
			}
	?>