<?php
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');



// Consulta incluyendo la columna 'imagen'

if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    
    // Limpiamos el texto por si acaso antes de meterlo a la consulta
       $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    
    // Consulta con filtro (busca coincidencias en nombre o username)
       $query = "SELECT codigo_licencia, juego_licencia, propietario_licencia, empresa_licencia, imagen
                 FROM licencias 
                 WHERE juego_licencia LIKE '%$busqueda%'";
    } else {
        // Si la barra está vacía, trae todos los usuarios como siempre
        $query = "SELECT codigo_licencia, juego_licencia, propietario_licencia, empresa_licencia, imagen FROM licencias";
    }

                    
$listaLicencias = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaLicencias[] = array(
                'codigo_licencia'      => $renglon['codigo_licencia'],
                'juego_licencia'       => $renglon['juego_licencia'],
                'propietario_licencia' => $renglon['propietario_licencia'],
                'empresa_licencia'     => $renglon['empresa_licencia'],
                'imagen'               => $renglon['imagen']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}
?>

<link rel="stylesheet" href="estilos/disco.css">

<h2>Lista de Licencias</h2>

<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
      <p>Resultados para: <b><?= $_GET['buscar'] ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verlistaLicencias">Volver a la lista completa</a>
     </p>
  <?php } ?>
             <!--empty hace que no se muestre una tabla vacia y solo mostrar el mensaje que no encontro nada parecido-->
  <?php if (empty($listaLicencias)) { ?>
     <p>No se encontraron usuarios que coincidan con la busqueda :c</p>
  <?php } else { ?> 


<!-- Disco siempre visible con imagen por defecto cd.jpg -->
<div class="contenedor-disco" style="position: relative;">
    <img id="discoPrincipal" src="licencias/imageneslicencias/cd.jpg" alt="Disco del juego" class="disco-grande">
    <canvas id="canvasPedazos" style="position: absolute; top: 0; left: 0; pointer-events: none; display: none;"></canvas>
</div>

<table border="1"> 
   <tr>
     <th>codigo_licencia</th>
     <th>juego_licencia</th>
     <th>propietario_licencia</th>
     <th>empresa_licencia</th>
     <th colspan="2">Acciones</th>
   </tr>
   
   <?php foreach ($listaLicencias as $campos) { ?>
   <!-- Si el registro no tiene imagen, usa cd.jpg -->
   <?php $imgFila = !empty($campos['imagen']) ? $campos['imagen'] : 'cd.jpg'; ?>
   <tr class="fila-licencia" data-imagen="licencias/imageneslicencias/<?=$imgFila?>">
     <td><?=$campos['codigo_licencia']?></td>
     <td><?=$campos['juego_licencia']?></td>
     <td><?=$campos['propietario_licencia']?></td>
     <td><?=$campos['empresa_licencia']?></td>
     
     <td><a class="btn-eliminar" href="http://localhost/Proyecto_404/?accion=EliminarLicencia&codigo_licencia=<?=$campos['codigo_licencia']?>">ELIMINAR</a></td>
     <td><a href="http://localhost/Proyecto_404/?accion=verFormModificarLicencia&codigo_licencia=<?=$campos['codigo_licencia']?>">MODIFICAR</a></td>
   </tr>
   <?php } ?>
</table> <?php
	 }//fin del foreach, NO borrar
   ?>


<script>
    const disco = document.getElementById('discoPrincipal');
    const canvas = document.getElementById('canvasPedazos');
    const ctx = canvas.getContext('2d');
    const filas = document.querySelectorAll('.fila-licencia');
    const botonesEliminar = document.querySelectorAll('.btn-eliminar');
    const imagenDefault = 'licencias/imageneslicencias/cd.jpg';
    let eliminando = false;

    // 1. Cambiar imagen y girar disco al pasar el mouse por la fila
    filas.forEach(fila => {
        fila.addEventListener('mouseenter', () => {
            if (eliminando) return;
            const rutaImagen = fila.getAttribute('data-imagen');
            disco.src = rutaImagen || imagenDefault;
            disco.classList.add('activo');
        });

        fila.addEventListener('mouseleave', () => {
            if (eliminando) return;
            disco.src = imagenDefault;
            disco.classList.remove('activo');
        });
    });

    // 2. Al hacer clic en ELIMINAR: muestra disco de esa fila -> delay -> rompe en pedazos -> elimina en BD
    botonesEliminar.forEach(boton => {
        boton.addEventListener('click', (e) => {
            e.preventDefault();
            if (eliminando) return;
            eliminando = true;

            const urlEliminar = boton.getAttribute('href');
            const fila = boton.closest('.fila-licencia');
            const rutaImagen = fila.getAttribute('data-imagen');

            disco.src = rutaImagen || imagenDefault;
            disco.style.visibility = 'visible';
            disco.classList.add('activo');

            // Delay de 600ms antes de romper el disco
            setTimeout(() => {
                romperDiscoEnPedazos(disco, () => {
                    window.location.href = urlEliminar;
                });
            }, 600);
        });
    });

    function romperDiscoEnPedazos(imgElement, alTerminar) {
        const rect = imgElement.getBoundingClientRect();
        const contRect = imgElement.parentElement.getBoundingClientRect();

        const w = rect.width || 200;
        const h = rect.height || 200;
        canvas.width = w + 160;
        canvas.height = h + 160;
        canvas.style.left = (rect.left - contRect.left - 80) + 'px';
        canvas.style.top = (rect.top - contRect.top - 80) + 'px';
        canvas.style.display = 'block';

        // Ocultar la imagen entera original
        imgElement.style.visibility = 'hidden';

        // Dividir en 16 pedazos (cuadrícula 4x4)
        const filasGrid = 4;
        const colsGrid = 4;
        const pedazos = [];
        const centroX = w / 2;
        const centroY = h / 2;

        for (let f = 0; f < filasGrid; f++) {
            for (let c = 0; c < colsGrid; c++) {
                const sx = (imgElement.naturalWidth / colsGrid) * c;
                const sy = (imgElement.naturalHeight / filasGrid) * f;
                const sw = imgElement.naturalWidth / colsGrid;
                const sh = imgElement.naturalHeight / filasGrid;

                const dx = (w / colsGrid) * c;
                const dy = (h / filasGrid) * f;
                const dw = w / colsGrid;
                const dh = h / filasGrid;

                const angulo = Math.atan2((dy + dh / 2) - centroY, (dx + dw / 2) - centroX);
                const fuerza = 2 + Math.random() * 4;

                pedazos.push({
                    sx, sy, sw, sh,
                    x: dx + 80,
                    y: dy + 80,
                    dw, dh,
                    vx: Math.cos(angulo) * fuerza,
                    vy: Math.sin(angulo) * fuerza - 2,
                    rotacion: 0,
                    vRot: (Math.random() - 0.5) * 0.25,
                    opacidad: 1
                });
            }
        }

        function animar() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            let siguenVisibles = false;

            pedazos.forEach(p => {
                p.x += p.vx;
                p.y += p.vy;
                p.vy += 0.25; // gravedad
                p.rotacion += p.vRot;
                p.opacidad -= 0.025;

                if (p.opacidad > 0) {
                    siguenVisibles = true;
                    ctx.save();
                    ctx.globalAlpha = Math.max(0, p.opacidad);
                    ctx.translate(p.x + p.dw / 2, p.y + p.dh / 2);
                    ctx.rotate(p.rotacion);

                    ctx.drawImage(
                        imgElement,
                        p.sx, p.sy, p.sw, p.sh,
                        -p.dw / 2, -p.dh / 2, p.dw, p.dh
                    );
                    ctx.restore();
                }
            });

            if (siguenVisibles) {
                requestAnimationFrame(animar);
            } else {
                alTerminar();
            }
        }

        requestAnimationFrame(animar);
    }
</script>