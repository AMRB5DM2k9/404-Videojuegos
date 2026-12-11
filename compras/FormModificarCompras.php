	<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_compra = $_GET['id_compra'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  
  
  //Crear la consulta/sentencia 
  $query = "SELECT id_compra,costo,fecha_compra,id_juegos_comprados FROM compras WHERE id_compra= '$id_compra' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion,$query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listaCompras = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosAlumno = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_compra'=>$renglon['id_compra'],
				'costo'=>$renglon['costo'],
				'fecha_compra'=>$renglon['fecha_compra'],
				'id_juegos_comprados'=>$renglon['id_juegos_comprados'],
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



<h2>Formulario para MODIFICAR compras</h2>

<!--Formulario para modificar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)id_juegos_comprados  del formualrio, se recomienda escribir el mismo nombre que en el atributo id_juegos_comprados realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	id_juegos_comprados datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar alumno es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormmodificarCompras" id="FormmodificarCompras" action="compras/modificarCompras.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>id_compra*
			<input type="text" name="txtid_compras" id="txtid_compras" value="<?=$DatosAlumno['id_compra']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
		
		<label>costo*
			<input type="text" name="txtcosto" id="txtcosto" value="<?=$DatosAlumno['costo']?>" required /> <!--debe estar separado el required-->

   		</label></br></br>

			<label>fecha_compra*
			<input type="text" name="txtfecha_compra" id="txtfecha_compra" value="<?=$DatosAlumno['fecha_compra']?>" required /> <!--debe estar separado el required-->
	
			</label></br></br>

		<label>id_juegos_comprados* 
			<input type="text" name="txtid_juegos_comprados" id="txtid_juegos_comprados" value="<?=$DatosAlumno['id_juegos_comprados']?>" required />
		</label><br><br>

		<input type="submit" name="btnModificarCompra" id="btnModificarCompra" value="Guardar cambios" />



</form>
</center>
