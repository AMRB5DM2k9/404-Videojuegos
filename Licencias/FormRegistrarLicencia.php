<h2>Formulario para registrar Licencias</h2>

<!--Formulario para registrar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)Nombre del fomrulario
	2.- (id) identificador del formualrio, se recomienda escribir el mismo nombre que en el atributo Nombre
	3.- (action )accion/funcion que va a realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	Nombre correcto de las tablas de una base de datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	

	

<center>
    <form name="FormRegistrarLicencia" id="FormRegistrarLicencia" action="licencias/AgregarLicencia.php" method="POST" enctype="multipart/form-data">
        <label>Codigo de Licencia*
            <input type="text" name="txtCodigo_Licencia" id="txtCodigo_Licencia" required />
        </label><br><br>

        <label>Juego de la Licencia*
            <input type="text" name="txtJuegoLicencia" id="txtJuegoLicencia" required />
        </label><br><br>

        <label>Propietario de la licencia*
            <input type="text" name="txtPropietarioLicencia" id="txtPropietarioLicencia" required />
        </label><br><br>

        <label>Empresa representante*
            <input type="text" name="txtEmpresaLicencia" id="txtEmpresaLicencia" required />
        </label><br><br>

        <label>Imagen del Disco*
            <input type="file" name="txtImagenLicencia" id="txtImagenLicencia" accept="image/*" required />
        </label><br><br>

        <input type="submit" name="btnRegistrarLicencia" id="btnRegistrarLicencia" value="Guardar" />
    </form>
</center>
</center>