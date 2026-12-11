<?php
// Variable conexion a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

// Arreglo inicializado vacío por seguridad
$listaEdiciones = array();

// Crear la consulta/sentencia (SE AGREGÓ EL CAMPO imagen)
if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT id_edicion, juego, edicion, version_juego, num_lanzamiento, imagen  
                 FROM ediciones_juego 
                 WHERE juego LIKE '%$busqueda%'";

    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT id_edicion, juego, edicion, version_juego, num_lanzamiento, imagen FROM ediciones_juego";
    }
// Verificar que la consulta no tenga errores o que existan datos.
if($resultado = mysqli_query($conexion, $query))
{
    // Hay registros?
    if(mysqli_num_rows($resultado) > 0)
    {
        while($renglon = mysqli_fetch_assoc($resultado))
        {
            $listaEdiciones[] = array(
                'id_edicion'      => $renglon['id_edicion'],
                'juego'           => $renglon['juego'],
                'edicion'         => $renglon['edicion'],
                'version_juego'   => $renglon['version_juego'],
                'num_lanzamiento' => $renglon['num_lanzamiento'],
                'imagen'          => $renglon['imagen'] // NUEVO CAMPO
            );
        }
    }
}
else
{	
    echo mysqli_error($conexion);
}
?>

<h2>Lista de Ediciones</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaEdiciones">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaEdiciones)) { ?>
     <p>No se encontraron ediciones que coincidan con la busqueda :c</p>
  <?php } else { ?>



<!-- ================= INICIO DEL CARRUSEL ================= -->
<?php if (count($listaEdiciones) > 0): ?>
    <div class="carrusel-contenedor">
        <?php foreach ($listaEdiciones as $indice => $campos): ?>
            <div class="carrusel-slide <?= ($indice === 0) ? 'activo' : '' ?>">
                <img 
                    src="images/ediciones/<?= htmlspecialchars($campos['imagen']) ?>" 
                    alt="<?= htmlspecialchars($campos['juego']) ?>"
                    onerror="this.src='images/logo.png';"
                >
                <div class="carrusel-texto">
                    <h3><?= htmlspecialchars($campos['juego']) ?></h3>
                    <p>Edición: <?= htmlspecialchars($campos['edicion']) ?> | Versión: <?= htmlspecialchars($campos['version_juego']) ?></p>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Flechas interactivas -->
        <button class="carrusel-btn prev" onclick="cambiarSlide(-1)">&#10094;</button>
        <button class="carrusel-btn next" onclick="cambiarSlide(1)">&#10095;</button>
    </div>

    <!-- Puntos indicadores -->
    <div class="carrusel-indicadores">
        <?php foreach ($listaEdiciones as $indice => $campos): ?>
            <span class="punto <?= ($indice === 0) ? 'activo' : '' ?>" onclick="irASlide(<?= $indice ?>)"></span>
        <?php endforeach; ?>
    </div>

    <script>
        let indiceActual = 0;
        const slides = document.querySelectorAll('.carrusel-slide');
        const puntos = document.querySelectorAll('.punto');

        function mostrarSlide(n) {
            if (slides.length === 0) return;

            if (n >= slides.length) indiceActual = 0;
            else if (n < 0) indiceActual = slides.length - 1;
            else indiceActual = n;

            slides.forEach(slide => slide.classList.remove('activo'));
            puntos.forEach(punto => punto.classList.remove('activo'));

            slides[indiceActual].classList.add('activo');
            puntos[indiceActual].classList.add('activo');
        }

        function cambiarSlide(direccion) {
            mostrarSlide(indiceActual + direccion);
        }

        function irASlide(indice) {
            mostrarSlide(indice);
        }

        // Cambio automático cada 10 segundos
        setInterval(() => cambiarSlide(1), 10000);
    </script>
<?php else: ?>
    <p style="text-align:center;">No hay ediciones registradas para mostrar en el carrusel.</p>
<?php endif; ?>
<!-- ================= FIN DEL CARRUSEL ================= -->

<table border="1"> 
    <tr>
        <th>id_edicion</th>
        <th>juego</th>
        <th>edicion</th>
        <th>version_juego</th>
        <th>num_lanzamiento</th>
        <th colspan="2">Acciones</th>
    </tr>
   
    <?php foreach($listaEdiciones AS $campos) { ?>
    <tr>
        <td><?=$campos['id_edicion']?></td>
        <td><?=$campos['juego']?></td>
        <td><?=$campos['edicion']?></td>
        <td><?=$campos['version_juego']?></td>
        <td><?=$campos['num_lanzamiento']?></td>
        <td><a href="http://localhost/Proyecto_404/?accion=EliminarEdicion&id_edicion=<?=$campos['id_edicion']?>">ELIMINAR</a></td>
        <td><a href="http://localhost/Proyecto_404/?accion=verFormModificarEdicion&id_edicion=<?=$campos['id_edicion']?>">MODIFICAR</a></td>
    </tr>
    <?php } ?>
</table> <?php }?>
 