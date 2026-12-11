<?php
$id_empleado = $_GET['id_empleado'];
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

$query = "SELECT id_empleado, nombre, edad, puesto, horario FROM empleados WHERE id_empleado = '$id_empleado'";
$DatosEmpleado = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $DatosEmpleado = array(
                'id_empleado' => $renglon['id_empleado'],
                'nombre'      => $renglon['nombre'],
                'edad'        => $renglon['edad'],
                'puesto'      => $renglon['puesto'],
                'horario'     => $renglon['horario']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}
?>

<h2>Formulario para MODIFICAR Empleados</h2>

<center>
    <form name="FormmodificarEmpleado" id="FormmodificarEmpleado" action="Empleados/modificarEmpleado.php" method="POST">
        <label>id_empleado*
            <input type="text" name="txtid_empleado" id="txtid_empleado" value="<?= $DatosEmpleado['id_empleado'] ?>" readonly />
        </label><br><br>
    
        <label>Nombre*
            <input type="text" name="txtNombre" id="txtNombre" value="<?= $DatosEmpleado['nombre'] ?>" required />
        </label><br><br>
    
        <label>Edad*
            <input type="text" name="txtedad" id="txtedad" value="<?= $DatosEmpleado['edad'] ?>" required />
        </label><br><br>
    
        <label>Puesto*
            <input type="text" name="txtPuesto" id="txtPuesto" value="<?= $DatosEmpleado['puesto'] ?>" required />
        </label><br><br>

        <label>Horario*
            <input type="text" name="txtHorario" id="txtHorario" value="<?= $DatosEmpleado['horario'] ?>" required />
        </label><br><br>
    
        <input type="submit" name="btnModificarEmpleado" id="btnModificarEmpleado" value="Guardar cambios" />
    </form>
</center>