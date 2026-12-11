<?php
//Recibir el ID del cliente
$id_desarrollador = $_REQUEST['id_desarrollador'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM desarrolladores WHERE id_desarrollador='$id_desarrollador'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Desarrollador eliminado con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verlistaDesarrolladores" id="Eliminarboton">Lista Desarrolladores</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar el desarrollador</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>