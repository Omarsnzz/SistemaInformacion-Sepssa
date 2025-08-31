<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mantenimientoSeleccionado = null;

// Procesar el formulario de selección de mantenimiento
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $ID_Mantenimiento = $_POST["ID_Mantenimiento"];

    $sql = "SELECT ID_Mantenimiento, FechaHoraSERV, FechaEntrega, N_Unidad
            FROM mantenimiento
            WHERE ID_Mantenimiento = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Mantenimiento);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $mantenimientoSeleccionado = mysqli_fetch_assoc($result);
        } else {
            echo "ERROR: No se pudo obtener la información del mantenimiento. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT ID_Mantenimiento, FechaHoraSERV, FechaEntrega, N_Unidad FROM mantenimiento";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Mantenimiento</title>
    <link rel="stylesheet" href="DetalleMANT.css"> <!-- Actualizado para apuntar al nuevo archivo CSS -->
</head>
<body>

<div class="container"> <!-- Contenedor principal añadido -->
    <div class="mantenimiento-seleccionado-container"> <!-- Contenedor de selección de mantenimiento -->
        <h2>Seleccionar Mantenimiento para Ver Detalles</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <label for="ID_Mantenimiento">Mantenimiento:</label>
            <select id="ID_Mantenimiento" name="ID_Mantenimiento">
                <?php 
                if (mysqli_num_rows($result) > 0) {
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . $row["ID_Mantenimiento"] . "'>" . "ID: " . $row["ID_Mantenimiento"] . " - Unidad: " . $row["N_Unidad"] . "</option>";
                    }
                } else {
                    echo "<option>No hay mantenimientos disponibles</option>";
                }
                ?>
            </select>
            <input type="submit" name="seleccionar" value="Ver Detalles">
        </form>
    </div>

    <?php if ($mantenimientoSeleccionado): ?>
    <div class="detalles-mantenimiento-container"> <!-- Contenedor de detalles de mantenimiento -->
        <h2>Detalles del Mantenimiento</h2>
        <p><strong>ID de Mantenimiento:</strong> <?php echo $mantenimientoSeleccionado['ID_Mantenimiento']; ?></p>
        <p><strong>Fecha y Hora de Servicio:</strong> <?php echo $mantenimientoSeleccionado['FechaHoraSERV']; ?></p>
        <p><strong>Fecha de Entrega:</strong> <?php echo $mantenimientoSeleccionado['FechaEntrega']; ?></p>
        <p><strong>Número de Unidad:</strong> <?php echo $mantenimientoSeleccionado['N_Unidad']; ?></p>
    </div>
    <?php endif; ?>
</div> <!-- Fin del contenedor principal -->

<?php mysqli_close($mysqli); ?>
</body>
</html>
