<link rel="stylesheet" type="text/css" href="estilos/botones.css"/>

<?php
//Recibir el ID del cliente
$id_empleado = $_REQUEST['id_empleado'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM empleados WHERE id_empleado='$id_empleado'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Empleado eliminado con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaEmpleados" id="Eliminarboton">Lista empleados</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar empleado</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>