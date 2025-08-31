<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$servicioSeleccionado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $ID_Servicio = $_POST["ID_Servicio"];

    $sql = "SELECT s.ID_Servicio, s.Tipo, s.FechaInicio, s.FechaEntrega, u.N_Unidad, u.Chofer 
            FROM servicio s
            JOIN unidades u ON s.N_Unidad = u.N_Unidad
            WHERE s.ID_Servicio = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Servicio);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $servicioSeleccionado = mysqli_fetch_assoc($result);
        } else {
            echo "ERROR: No se pudo obtener la información del servicio. " . mysqli_error($mysqli);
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
    <title>Detalles del Servicio</title>
</head>
<body>

<h2>Seleccionar Servicio para Ver Detalles</h2>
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
    <input type="submit" name="seleccionar" value="Ver Detalles">
</form>

<?php if ($servicioSeleccionado): ?>
    <h2>Detalles del Servicio</h2>
    <p><strong>ID de Servicio:</strong> <?php echo $servicioSeleccionado['ID_Servicio']; ?></p>
    <p><strong>Tipo:</strong> <?php echo $servicioSeleccionado['Tipo']; ?></p>
    <p><strong>Fecha Inicio:</strong> <?php echo $servicioSeleccionado['FechaInicio']; ?></p>
    <p><strong>Fecha Entrega:</strong> <?php echo $servicioSeleccionado['FechaEntrega']; ?></p>
    <p><strong>Número de Unidad:</strong> <?php echo $servicioSeleccionado['N_Unidad']; ?></p>
    <p><strong>Chofer:</strong> <?php echo $servicioSeleccionado['Chofer']; ?></p>
<?php endif; ?>

</body>
</html>

<?php mysqli_close($mysqli); ?>
