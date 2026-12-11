<h2>Formulario para registrar Plataformas</h2>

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
    <form name="FormRegistrarPlataforma" id="FormRegistrarPlataforma" action="Plataformas/AgregarPlataforma.php" method="POST" enctype="multipart/form-data">
        <label>Tipo Plataforma*
            <input type="text" name="txtTipo_Plataforma" id="txtTipo_Plataforma" required />
        </label><br><br>

        <label>Nombre Plataforma*
            <input type="text" name="txtNombre_Plataforma" id="txtNombre_Plataforma" required />
        </label><br><br>

        <label>Encargado de la plataforma*
            <input type="text" name="txtEncargado_Plataforma" id="txtEncargado_Plataforma" required />
        </label><br><br>

        <label>Logo / Imagen de Plataforma*
            <input type="file" name="txtImagen_Plataforma" id="txtImagen_Plataforma" accept="image/*" required />
        </label><br><br>

        <input type="submit" name="btnRegistrarPlataforma" id="btnRegistrarPlataforma" value="Guardar" />
    </form>
</center>
</center>