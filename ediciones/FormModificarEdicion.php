	<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_edicion = $_GET['id_edicion'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
 
  
  //Crear la consulta/sentencia 
  $query = "SELECT id_edicion, juego, edicion, version_juego, num_lanzamiento, imagen 
          FROM ediciones_juego 
          WHERE id_edicion = '$id_edicion'";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion,$query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listaEdiciones = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosEdicion = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_edicion'=>$renglon['id_edicion'],
				'juego'=>$renglon['juego'],
				'edicion'=>$renglon['edicion'],
				'version_juego'=>$renglon['version_juego'],
			    'num_lanzamiento'=>$renglon['num_lanzamiento'],
				'imagen'=> $renglon['imagen']
				 //NO LLEVA COMA
			   );//Fin del arreglo, NO BORRAR
		   }//Fin while, NO BORRAR
	  }//Fin del if, NO BORRAR
		  
  }
  else
  {	
	  //Si hubo un eror desplegarlo
	  echo mysqli_error($conexion);
  }
  
 
?>



<h2>Formulario para MODIFICAR Ediciones</h2>

<!--Formulario para modificar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)version_juego  del formualrio, se recomienda escribir el mismo nombre que en el atributo version_juego realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	version_juego datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar alumno es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormmodificarEdicion" id="FormmodificarEdicion" action="ediciones/modificarEdicion.php" method="POST" enctype="multipart/form-data" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>id_edicion*
			<input type="text" name="txtid_edicion" id="txtid_edicion" value="<?=$DatosEdicion['id_edicion']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
		
		<label>juego*
			<input type="text" name="txtjuego" id="txtjuego" value="<?=$DatosEdicion['juego']?>" required /> <!--debe estar separado el required-->

   		</label></br></br>

			<label>edicion*
			<input type="text" name="txtedicion" id="txtedicion" value="<?=$DatosEdicion['edicion']?>" required /> <!--debe estar separado el required-->
	
			</label></br></br>

		<label>version_juego* 
			<input type="text" name="txtversion_juego" id="txtversion_juego" value="<?=$DatosEdicion['version_juego']?>" required />
		</label><br><br>

		<label>num_lanzamiento* 
			<input type="text" name="txtnum_lanzamiento" id="txtnum_lanzamiento" value="<?=$DatosEdicion['num_lanzamiento']?>" required />
		</label><br><br>
			
			<!-- Vista previa de la imagen actual -->
			<label>Imagen actual:</label><br>
        <img src="images/ediciones/<?= htmlspecialchars($DatosEdicion['imagen']) ?>" alt="Imagen actual" width="150" onerror="this.src='images/logo.png';"><br><br>

        <!-- Campo oculto para conservar el nombre de la imagen actual si no se sube una nueva -->
        <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($DatosEdicion['imagen']) ?>" />

        <!-- Input para subir una nueva imagen (SIN required para que sea opcional) -->
        <label>Cambiar imagen (opcional):
            <input type="file" name="txtimagen" id="txtimagen" accept="image/*" />
        </label><br><br>

		<input type="submit" name="btnModificarEdicion" id="btnModificarEdicion" value="Guardar cambios"/>



</form>
</center>
