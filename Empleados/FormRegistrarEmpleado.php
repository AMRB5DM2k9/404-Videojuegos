<h2>Formulario para registrar empleados</h2>

<center>
    <form name="FormRegistrarEmpleado" id="FormRegistrarEmpleado" action="Empleados/AgregarEmpleado.php" method="POST" enctype="multipart/form-data">
        <label>Nombre*
            <input type="text" name="txtNombre" id="txtNombre" required />
        </label><br><br>
    
        <label>Edad*
            <input type="text" name="txtedad" id="txtedad" required />
        </label><br><br>
    
        <label>Puesto*
            <input type="text" name="txtPuesto" id="txtPuesto" required />
        </label><br><br>
    
        <label>Horario*
            <input type="text" name="txtHorario" id="txtHorario" required />
        </label><br><br>

        <label>Foto del empleado
            <input type="file" name="archivoFoto" id="archivoFoto" accept="image/*" />
        </label><br><br>
    
        <input type="submit" name="btnRegistrarEmpleado" id="btnRegistrarEmpleado" value="Guardar" />
    </form>
</center>