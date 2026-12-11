<?php
//Recibir el ID del cliente
$codigo_departamento = $_REQUEST['codigo_departamento'];

//Conexion a la base de datos
$conexion = new mysqli('localhost','root','','basededatos_404');

//Sentencia para eliminar cliente
$query = "DELETE FROM departamentos WHERE codigo_departamento='$codigo_departamento'";

//Verificar si se ejecuto la consulta
if($resultado = mysqli_query($conexion,$query))
{
?>
    <h2>Departamento eliminado con exito</h2>
    <div id=DivEliminar>
      <a href="http://localhost/Proyecto_404/?accion=verListaDepartamentos" id="Eliminarboton">Lista departamentos</a>
    </div>

<?php
}
else
{
?>
    <h2>Error al eliminar departamento</h2>
    <h2><?=mysqli_error($conexion)?></h2>
<?php
}
?>