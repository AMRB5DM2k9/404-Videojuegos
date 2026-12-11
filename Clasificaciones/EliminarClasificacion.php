	<?php

		$conexion = new mysqli('localhost','root','','basededatos_404');

		$id_clasificacion = (int) $_GET['id_clasificacion'];

		$query = "DELETE FROM clasificaciones_edad WHERE 	id_clasificacion = $id_clasificacion";

		if(mysqli_query($conexion,$query))
			{?>
    <h2>Clasificac&iacuten eliminada con &eacute;xito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaClasificacion" id="Eliminarboton">Lista Clasificaci&oacuten</a>
       </div>

			<?php }
		else
			{
				echo mysqli_error($conexion);
			}
	?>