<?php
//Recibir el ID del cliente
$id_usuarios = $_REQUEST['id_usuarios'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM usuarios WHERE id_usuarios='$id_usuarios'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Usuario eliminado con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verlistaUsuarios" id="Eliminarboton">Lista usuarios</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar el usuario</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>