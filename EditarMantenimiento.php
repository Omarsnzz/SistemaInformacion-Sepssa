<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";
$mantenimientoSeleccionado = null;
$unidades = mysqli_query($mysqli, "SELECT N_Unidad FROM Unidades");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar"])) {
    $ID_Mantenimiento = $_POST["ID_Mantenimiento"];
    $FechaHoraSERV = $_POST["FechaHoraSERV"];
    $FechaEntrega = $_POST["FechaEntrega"];
    $N_Unidad = $_POST["N_Unidad"];

    $sql = "UPDATE mantenimiento SET FechaHoraSERV=?, FechaEntrega=?, N_Unidad=? WHERE ID_Mantenimiento=?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "sssi", $FechaHoraSERV, $FechaEntrega, $N_Unidad, $ID_Mantenimiento);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Mantenimiento actualizado exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo actualizar el mantenimiento. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $ID_Mantenimiento = $_POST["ID_Mantenimiento"];

    $sql = "SELECT * FROM mantenimiento WHERE ID_Mantenimiento = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Mantenimiento);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $mantenimientoSeleccionado = mysqli_fetch_assoc($result);
        } else {
            $mensaje = "ERROR: No se pudo obtener la información del mantenimiento. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT ID_Mantenimiento FROM mantenimiento";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Mantenimiento</title>
</head>
<body>

<h2>Seleccionar Mantenimiento para Editar</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="ID_Mantenimiento">Mantenimiento:</label>
    <select id="ID_Mantenimiento" name="ID_Mantenimiento">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["ID_Mantenimiento"] . "'>" . $row["ID_Mantenimiento"] . "</option>";
            }
        } else {
            echo "<option>No hay mantenimientos disponibles</option>";
        }
        ?>
    </select>
    <input type="submit" name="seleccionar" value="Seleccionar">
</form>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if ($mantenimientoSeleccionado): ?>
    <h2>Editar Mantenimiento</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" name="ID_Mantenimiento" value="<?php echo $mantenimientoSeleccionado['ID_Mantenimiento']; ?>">
        <label for="FechaHoraSERV">Fecha y Hora del Servicio:</label>
        <input type="datetime-local" id="FechaHoraSERV" name="FechaHoraSERV" value="<?php echo date('Y-m-d\TH:i', strtotime($mantenimientoSeleccionado['FechaHoraSERV'])); ?>" required>
        <label for="FechaEntrega">Fecha de Entrega:</label>
        <input type="date" id="FechaEntrega" name="FechaEntrega" value="<?php echo $mantenimientoSeleccionado['FechaEntrega']; ?>" required>
        <label for="N_Unidad">Número de Unidad:</label>
        <select id="N_Unidad" name="N_Unidad" required>
            <?php 
            if (mysqli_num_rows($unidades) > 0) {
                while($unidad = mysqli_fetch_assoc($unidades)) {
                    echo "<option value='" . $unidad["N_Unidad"] . "'" . ($unidad["N_Unidad"] == $mantenimientoSeleccionado['N_Unidad'] ? " selected" : "") . ">" . $unidad["N_Unidad"] . "</option>";
                }
            } else {
                echo "<option>No hay unidades disponibles</option>";
            }
            ?>
        </select>
        <input type="submit" name="editar" value="Guardar Cambios">
    </form>
<?php endif; ?>