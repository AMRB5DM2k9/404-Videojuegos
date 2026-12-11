<?php
//Recibir el ID del cliente
$codigo_licencia = $_REQUEST['codigo_licencia'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM licencias WHERE codigo_licencia='$codigo_licencia'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Licencia eliminado con exito</h2>
    <div id=DivEliminar>
    <a href="http://localhost/Proyecto_404/?accion=verListaLicencias" id="Eliminarboton">Lista licencias</a>
    </div>
<?php
}
else
{
?>
    <h2>Error al eliminar licencia</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>