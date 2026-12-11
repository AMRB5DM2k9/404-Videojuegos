	<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_biblioteca = $_GET['id_biblioteca'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  //print_r ($conexion);
  
  //Crear la consulta/sentencia 
  $query = "SELECT id_biblioteca,cantidad_juegos,cantidad_contenidoExtra,cantidad_listaDeseados, cantidad_favoritos FROM bibliotecaspersonales WHERE id_biblioteca= '$id_biblioteca' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion,$query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listaBibliotecas = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosBibliotecas = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_biblioteca'=>$renglon['id_biblioteca'],
				'cantidad_juegos'=>$renglon['cantidad_juegos'],
				'cantidad_contenidoExtra'=>$renglon['cantidad_contenidoExtra'],
				'cantidad_listaDeseados'=>$renglon['cantidad_listaDeseados'],
				'cantidad_listaDeseados'=>$renglon['cantidad_listaDeseados'],
				'cantidad_favoritos'=>$renglon['cantidad_favoritos']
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



<h2>Formulario para MODIFICAR bibliotecas</h2>

<!--Formulario para modificar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)cantidad_listaDeseados  del formualrio, se recomienda escribir el mismo nombre que en el atributo cantidad_listaDeseados realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	cantidad_listaDeseados datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar alumno es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormmodificarBibliotecas" id="FormmodificarBibliotecas" action="bibliotecas/modificarBibliotecas.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
			<label>id_biblioteca*
				<input type="text" name="txtid_biblioteca" id="txtid_biblioteca" value="<?=$DatosBibliotecas['id_biblioteca']?>" readonly /> <!--debe estar separado el required-->
	
			</label></br></br>
		
			<label>cantidad_juegos*
				<input type="text" name="txtcantidad_juegos" id="txtcantidad_juegos" value="<?=$DatosBibliotecas['cantidad_juegos']?>" required /> <!--debe estar separado el required-->

   			</label></br></br>

			<label>cantidad_contenidoExtra*
			<input type="text" name="txtcantidad_contenidoExtra" id="txtcantidad_ContenidoExtra" value="<?=$DatosBibliotecas['cantidad_contenidoExtra']?>" required /> <!--debe estar separado el required-->
	
			</label></br></br>

			<label>cantidad_listaDeseados* 
			<input type="text" name="txtcantidad_listaDeseados" id="txtcantidad_listaDeseados" value="<?=$DatosBibliotecas['cantidad_listaDeseados']?>" required />
		</label><br><br>

		<label>cantidad_favoritos* 
			<input type="text" name="txtcantidad_favoritos" id="txtcantidad_favoritos" value="<?=$DatosBibliotecas['cantidad_favoritos']?>" required />
		</label><br><br>

		<input type="submit" name="btnModificarBibliotecas" id="btnModificarCompra" value="Guardar cambios" />



</form>
</center>
