<?php
// Recibir el ID de la edición
$id_edicion = $_REQUEST['id_edicion'];

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

// 1. Buscar el nombre de la imagen ANTES de borrar el registro
$queryImagen = "SELECT imagen FROM ediciones_juego WHERE id_edicion = '$id_edicion'";
$resImagen = mysqli_query($conexion, $queryImagen);
$nombreImagen = '';

if ($resImagen && mysqli_num_rows($resImagen) > 0) {
    $fila = mysqli_fetch_assoc($resImagen);
    $nombreImagen = $fila['imagen'];
}

// 2. Sentencia para eliminar el registro de la base de datos
$query = "DELETE FROM ediciones_juego WHERE id_edicion = '$id_edicion'";

// 3. Verificar si se ejecutó la consulta
if ($resultado = mysqli_query($conexion, $query))
{
    // 4. Eliminar el archivo físico de la imagen (siempre que no sea default.jpg)
    if (!empty($nombreImagen) && $nombreImagen !== 'default.jpg') {
        $rutaImagen = "images/ediciones/" . $nombreImagen;
        
        // Si el archivo existe en esa ruta, se borra del servidor
        if (file_exists($rutaImagen)) {
            unlink($rutaImagen);
        } elseif (file_exists("../" . $rutaImagen)) {
            // Respaldo por si el archivo se ejecuta desde la subcarpeta ediciones/
            unlink("../" . $rutaImagen);
        }
    }
?>
    
    <h2>Edici&oacuten eliminada con exito</h2>
    <div id=DivEliminar>
       <a href="http://localhost/Proyecto_404/?accion=verListaEdiciones" id="Eliminarboton">Lista ediciones</a>
       </div>
<?php
}
else
{
?>
    <h2>Error al eliminar la edición :c</h2>
    <h2><?= mysqli_error($conexion) ?></h2>
<?php
}
?>