
<?php
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

// 1. Consulta con o sin filtro de búsqueda
if (isset($_GET['buscar']) && $_GET['buscar'] != "") {
    $busqueda = mysqli_real_escape_string($conexion, $_GET['buscar']);
    $query = "SELECT id_plataforma, tipo_plataforma, nombre_plataforma, encargado_plataforma, imagen  
              FROM plataformas 
              WHERE nombre_plataforma LIKE '%$busqueda%' OR tipo_plataforma LIKE '%$busqueda%'";
} else {
    $query = "SELECT id_plataforma, tipo_plataforma, nombre_plataforma, encargado_plataforma, imagen FROM plataformas";
}

$listaPlataformas = array();

if ($resultado = mysqli_query($conexion, $query)) {
    if (mysqli_num_rows($resultado) > 0) {
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaPlataformas[] = array(
                'id_plataforma'        => $renglon['id_plataforma'],
                'tipo_plataforma'      => $renglon['tipo_plataforma'],
                'nombre_plataforma'    => $renglon['nombre_plataforma'],
                'encargado_plataforma' => $renglon['encargado_plataforma'],
                'imagen'               => $renglon['imagen']
            );
        }
    }
} else {
    echo mysqli_error($conexion);
}
?>

<style>
    /* Contenedor del revólver */
    .contenedor-revolver {
        position: relative;
        width: 260px;
        height: 260px;
        margin: 20px auto;
        border-radius: 50%;
        border: 3px dashed #888;
        display: flex;
        justify-content: center;
        align-items: center;
        animation: girarRevolver 12s linear infinite;
    }

    .contenedor-revolver:hover {
        animation-play-state: paused;
    }

    .bala-plataforma {
        position: absolute;
        width: 55px;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #333;
        background: #fff;
        animation: contraGiro 12s linear infinite;
    }

    .contenedor-revolver:hover .bala-plataforma {
        animation-play-state: paused;
    }

    @keyframes girarRevolver {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes contraGiro {
        from { transform: rotate(0deg); }
        to { transform: rotate(-360deg); }
    }
</style>

<h2>Lista de Plataformas</h2>

<!-- Barra de búsqueda -->


<?php if (isset($_GET['buscar']) && $_GET['buscar'] != "") { ?>
    <p>Resultados para: <b><?= htmlspecialchars($_GET['buscar']) ?></b> | 
        <a href="http://localhost/Proyecto_404/?accion=verListaPlataformas">Volver a la lista completa</a>
    </p>
<?php } ?>

<?php if (empty($listaPlataformas)) { ?>
    <p>No se encontraron plataformas que coincidan con la búsqueda :c</p>
<?php } else { ?>

    <!-- Tambor giratorio de plataformas disponibles -->
    <div class="contenedor-revolver" id="revolverPlataformas">
        <?php foreach ($listaPlataformas as $campos) { 
            if (!empty($campos['imagen'])) { ?>
                <img class="bala-plataforma" 
                     src="Plataformas/imagenesplataformas/<?=$campos['imagen']?>" 
                     alt="<?=$campos['nombre_plataforma']?>" 
                     title="<?=$campos['nombre_plataforma']?>">
        <?php } 
        } ?>
    </div>

    <table border="1"> 
       <tr>
         <th>id_plataforma</th>
         <th>tipo_plataforma</th>
         <th>nombre_plataforma</th>
         <th>encargado_plataforma</th>
         <th colspan="2">Acciones</th>
       </tr>
       
       <?php foreach ($listaPlataformas as $campos) { ?>
       <tr>
         <td><?=$campos['id_plataforma']?></td>
         <td><?=$campos['tipo_plataforma']?></td>
         <td><?=$campos['nombre_plataforma']?></td>
         <td><?=$campos['encargado_plataforma']?></td>
         
         <td><a href="http://localhost/Proyecto_404/?accion=EliminarPlataforma&id_plataforma=<?=$campos['id_plataforma']?>">ELIMINAR</a></td>
         <td><a href="http://localhost/Proyecto_404/?accion=verFormModificarPlataforma&id_plataforma=<?=$campos['id_plataforma']?>">MODIFICAR</a></td>
       </tr>
       <?php } ?>
    </table>
<?php } ?>

<script>
    const items = document.querySelectorAll('.bala-plataforma');
    const total = items.length;
    const radio = 95;

    items.forEach((img, index) => {
        const angulo = (index / total) * (2 * Math.PI);
        const x = Math.cos(angulo) * radio;
        const y = Math.sin(angulo) * radio;

        img.style.left = `calc(50% + ${x}px - 27.5px)`;
        img.style.top = `calc(50% + ${y}px - 27.5px)`;
    });
</script>
