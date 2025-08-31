<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";
$servicioSeleccionado = null;

// Consulta para obtener las unidades disponibles
$unidades = mysqli_query($mysqli, "SELECT N_Unidad FROM unidades");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar"])) {
    $ID_Servicio = $_POST["ID_Servicio"];
    $Tipo = $_POST["Tipo"];
    $FechaInicio = $_POST["FechaInicio"];
    $FechaEntrega = $_POST["FechaEntrega"];
    $N_Unidad = $_POST["N_Unidad"];

    $sql = "UPDATE servicio SET Tipo=?, FechaInicio=?, FechaEntrega=?, N_Unidad=? WHERE ID_Servicio=?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "sssii", $Tipo, $FechaInicio, $FechaEntrega, $N_Unidad, $ID_Servicio);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Servicio actualizado exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo actualizar el servicio. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $ID_Servicio = $_POST["ID_Servicio"];

    $sql = "SELECT * FROM servicio WHERE ID_Servicio = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Servicio);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $servicioSeleccionado = mysqli_fetch_assoc($result);
        } else {
            $mensaje = "ERROR: No se pudo obtener la información del servicio. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT ID_Servicio, Tipo FROM servicio";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Servicio</title>
    <script type="text/javascript">
        function confirmarEdicion() {
            return confirm("¿Seguro que quieres editar este servicio?");
        }
    </script>
</head>
<body>

<h2>Seleccionar Servicio para Editar</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="ID_Servicio">Servicio:</label>
    <select id="ID_Servicio" name="ID_Servicio">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["ID_Servicio"] . "'>" . $row["ID_Servicio"] . " - " . $row["Tipo"] . "</option>";
            }
        } else {
            echo "<option>No hay servicios disponibles</option>";
        }
        ?>
    </select>
    <input type="submit" name="seleccionar" value="Seleccionar">
</form>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if ($servicioSeleccionado): ?>
    <h2>Editar Servicio</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" onsubmit="return confirmarEdicion();">
        <input type="hidden" name="ID_Servicio" value="<?php echo $servicioSeleccionado['ID_Servicio']; ?>">
        <label for="Tipo">Tipo:</label>
        <input type="text" id="Tipo" name="Tipo" value="<?php echo $servicioSeleccionado['Tipo']; ?>" required>
        <label for="FechaInicio">Fecha Inicio:</label>
        <input type="date" id="FechaInicio" name="FechaInicio" value="<?php echo $servicioSeleccionado['FechaInicio']; ?>" required>
        <label for="FechaEntrega">Fecha Entrega:</label>
        <input type="date" id="FechaEntrega" name="FechaEntrega" value="<?php echo $servicioSeleccionado['FechaEntrega']; ?>" required>
        <label for="N_Unidad">N Unidad:</label>
        <select id="N_Unidad" name="N_Unidad" required>
            <?php while ($unidad = mysqli_fetch_assoc($unidades)) {
                echo "<option value='{$unidad['N_Unidad']}'" . ($servicioSeleccionado['N_Unidad'] == $unidad['N_Unidad'] ? " selected" : "") . ">{$unidad['N_Unidad']}</option>";
            } ?>
        </select>
        <input type="submit" name="editar" value="Guardar Cambios">
    </form>
<?php endif; ?>

</body>
</html>

<?php mysqli_close($mysqli); ?>
