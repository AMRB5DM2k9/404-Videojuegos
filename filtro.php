<?php
$conexion = new mysqli('localhost', 'root', '', 'basededatos_404');

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// 1. Consulta base
$sql = "SELECT j.nombre, j.genero, j.precio, c.id_clasificacion 
        FROM juegos j
        LEFT JOIN clasificaciones_edad c ON j.id_clasificacion = c.id_clasificacion";

// 2. Filtro de ordenamiento
$orden = $_GET['orden_precio'] ?? '';

if ($orden === 'menor_mayor') {
    $sql .= " ORDER BY j.precio ASC";
} elseif ($orden === 'mayor_menor') {
    $sql .= " ORDER BY j.precio DESC";
}

// 3. Ejecutar consulta
$stmt = $conexion->prepare($sql);
$stmt->execute();
$resultado = $stmt->get_result();
$juegos = $resultado->fetch_all(MYSQLI_ASSOC);
?>

<!-- Tabla única de juegos con el filtro integrado en su encabezado -->
<table border="1">
    <thead>
        <tr>
            <th>Juego</th>
            <th>Género</th>
            <th>Clasificación</th>
            <th>
                <form method="GET" action="" style="margin: 0; display: flex; gap: 6px; align-items: center;">
                    <!-- Conserva la vista actual si cargas este archivo desde index.php?accion=... -->
                    <?php if (!empty($_GET['accion'])): ?>
                        <input type="hidden" name="accion" value="<?= htmlspecialchars($_GET['accion']) ?>">
                    <?php endif; ?>

                    <label for="orden_precio">Precio:</label>
                    <select name="orden_precio" id="orden_precio">
                        <option value="">Sin ordenar</option>
                        <option value="menor_mayor" <?= ($orden === 'menor_mayor') ? 'selected' : '' ?>>
                            Menor a mayor
                        </option>
                        <option value="mayor_menor" <?= ($orden === 'mayor_menor') ? 'selected' : '' ?>>
                            Mayor a menor
                        </option>
                    </select>
                    <button type="submit">Filtrar</button>
                </form>
            </th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($juegos as $juego): ?>
            <tr>
                <td><?= htmlspecialchars($juego['nombre']) ?></td>
                <td><?= htmlspecialchars($juego['genero']) ?></td>
                <td><?= htmlspecialchars($juego['id_clasificacion']) ?></td>
                <td>$<?= number_format((float) $juego['precio'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>