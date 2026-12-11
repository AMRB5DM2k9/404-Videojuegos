<?php
// Variable conexion a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');





// 1. Consulta general o con filtro de búsqueda
if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    $query = "SELECT id_empleado, nombre, edad, puesto, horario, foto 
              FROM empleados 
              WHERE nombre LIKE '%$busqueda%' OR puesto LIKE '%$busqueda%'";
} else {
    $query = "SELECT id_empleado, nombre, edad, puesto, horario, foto FROM empleados";
}

$listaEmpleados = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaEmpleados[] = array(
                'id_empleado' => $renglon['id_empleado'],
                'nombre'      => $renglon['nombre'],
                'edad'        => $renglon['edad'],
                'puesto'      => $renglon['puesto'],
                'horario'     => $renglon['horario'],
                'foto'        => $renglon['foto']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}


// 2. Buscar el registro donde el puesto sea 'Gerente' y obtener su foto exacta de la BD
$queryGerente = "SELECT nombre, foto FROM empleados WHERE puesto = 'Gerente' LIMIT 1";
$resultadoGerente = mysqli_query($conexion, $queryGerente);

$gerente = null;
if ($resultadoGerente && mysqli_num_rows($resultadoGerente) > 0) {
    $gerente = mysqli_fetch_assoc($resultadoGerente);
}
?>

<!-- Tarjeta dinámica del Gerente -->
<div class="tarjeta-gerente">
    <?php if ($gerente != null): ?>
        <img src="Empleados/ImagenesEmpleados/<?= $gerente['foto'] ?>" alt="Foto de <?= $gerente['nombre'] ?>" class="foto-gerente">
        <div class="info-gerente">
            <span class="etiqueta-puesto activo">Gerente en Turno:</span>
            <h3><?= $gerente['nombre'] ?></h3>
        </div>
    <?php else: ?>
        <img src="Empleados/ImagenesEmpleados/gerentedisponible.png" alt="Puesto disponible" class="foto-gerente vacante">
        <div class="info-gerente">
            <span class="etiqueta-puesto disponible">Gerente en turno:</span>
            <h3>Puesto disponible</h3>
        </div>
    <?php endif; ?>
</div>

<h2>Lista de Empleados</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
    <p>Resultados para: <b><?= htmlspecialchars($_GET['buscar']) ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verListaEmpleados">Volver a la lista completa</a>
    </p>
<?php } ?>

<?php if (empty($listaEmpleados)) { ?>
    <p>No se encontraron empleados que coincidan con la búsqueda :c</p>
<?php } else { ?>


    <table border="1"> 
       <tr>
         <th>id_empleado</th>
         <th>nombre</th>
         <th>edad</th>
         <th>puesto</a>
         </th>
         <th>horario</th>
         <th colspan="2">Acciones</th>
       </tr>
       
       <?php foreach ($listaEmpleados as $campos): ?>
       <tr>
         <td><?= $campos['id_empleado'] ?></td>
         <td><?= $campos['nombre'] ?></td>
         <td><?= $campos['edad'] ?></td>
         <td><?= $campos['puesto'] ?></td>
         <td><?= $campos['horario'] ?></td>
         <td><a href="http://localhost/Proyecto_404/?accion=EliminarEmpleado&id_empleado=<?= $campos['id_empleado'] ?>">ELIMINAR</a></td>
         <td><a href="http://localhost/Proyecto_404/?accion=verFormModificarEmpleado&id_empleado=<?= $campos['id_empleado'] ?>">MODIFICAR</a></td>
       </tr>
       <?php endforeach; ?>
    </table>
<?php } ?>