<?php
//Recibir el ID del cliente
$id_plataforma = $_REQUEST['id_plataforma'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM plataformas WHERE id_plataforma='$id_plataforma'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Plataforma eliminada con exito</h2>
    <div id=DivEliminar> 
    <a href="http://localhost/Proyecto_404/?accion=verListaPlataformas" id="Eliminarboton">Lista licencias</a>
        </div>
<?php
}
else
{
?>
    <h2>Error al eliminar plataforma</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>