	<?php
//1.- Leer el ID del registro a modificar
//2.- crear la sentencia para recuperar TODOS los datos del registro a modificar

//PASO 1variable que lee el ID a modificar
$id_factura = $_GET['id_factura'];

//PASO 2: crear la sentencia de lectura del registro
  //Variable conexion a la base de datos
  
  $conexion = new mysqli('localhost', 'root', '', 'basededatos_404');
  
  
  
  //Crear la consulta/sentencia 
  $query = "SELECT id_factura,fecha,total,subtotal,iva,descuento FROM facturas WHERE id_factura= '$id_factura' ";
  
  //Verificar que la consulta no tenga errores o que existan datos.
  
  if($resultado = mysqli_query($conexion,$query))
  {
	  //Si todo esta bien, aqui agregar un arreglo para guardar la informacion
	  $listaFacturas = array();
	  
	  //Hay registros?
	  if(mysqli_num_rows($resultado)>0)
	  {
		  //mysqli_fetch_assoc, quiere decir acomodar la informacion
		   while($renglon = mysqli_fetch_assoc($resultado))
		   {
			   //QUITAR LOS CORCHETES, SOLO ES UN REGISTRO
			   $DatosFactura = array(
			   //INDICE de arreglo        CAMPO de la base de datos
			    'id_factura'=>$renglon['id_factura'],
				'fecha'=>$renglon['fecha'],
				'total'=>$renglon['total'],
				'subtotal'=>$renglon['subtotal'],
			    'iva'=>$renglon['iva'],
                'descuento'=>$renglon['descuento'],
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



<h2>Formulario para MODIFICAR facturas</h2>

<!--Formulario para modificar un alumno-->
<!--Requisito o datos en un (Datos) Formulario

    1.- (Name)subtotal  del formualrio, se recomienda escribir el mismo nombre que en el atributo subtotal realizar el formulario y quien lo va a realizar
	4.- (method)Metodo de envio de la informacion, SIEMPRE DEBE SER EL POST 
	
	subtotal datos es ARCHIVOS-->
	
	<!--Los atributos son los de color rojo-->
	
	
<!-- action se escribe la ruta y el archivo de codigo php que ejecutara la sentencia de insertar/agregar un archivo a la base de datos-->	
<!-- modificar alumno es donde se ejecuta la sentencia de actualiar un registro-->	
<center>
	<form name = "FormmodificarFacturas" id="FormmodificarFacturas" action="facturas/modificarFacturas.php" method="POST" >
		<!--El ID o llave primaria no se escribe en el formulario de REGISTRO-->
		
		<label>id_factura*
			<input type="text" name="txtid_factura" id="txtid_factura" value="<?=$DatosFactura['id_factura']?>" readonly /> <!--debe estar separado el required-->
	
		</label></br></br>
		
		<label>fecha*
			<input type="text" name="txtfecha" id="txtfecha" value="<?=$DatosFactura['fecha']?>" required /> <!--debe estar separado el required-->

   		</label></br></br>

			<label>total*
			<input type="text" name="txttotal" id="txttotal" value="<?=$DatosFactura['total']?>" required /> <!--debe estar separado el required-->
	
			</label></br></br>

		<label>subtotal* 
			<input type="text" name="txtsubtotal" id="txtsubtotal" value="<?=$DatosFactura['subtotal']?>" required />
		</label><br><br>

		<label>iva* 
			<input type="text" name="txtiva" id="txtiva" value="<?=$DatosFactura['iva']?>" required />
		</label><br><br>

		<label>descuento* 
			<input type="text" name="txtdescuento" id="txtdescuento" value="<?=$DatosFactura['descuento']?>" required />
		</label><br><br>

		<input type="submit" name="btnModificarFacturas" id="btnModificarFacturas" value="Guardar cambios" />



</form>
</center>
