<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$rutaSeleccionada = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $ID_Ruta = $_POST["ID_Ruta"];

    $sql = "SELECT r.ID_Ruta, r.Inicio, r.Destino, r.Fecha_Y_Hora, u.Chofer AS Entrega, c.nombre AS Recibe 
            FROM rutas r
            JOIN Unidades u ON r.Entrega = u.N_Unidad
            JOIN clientes c ON r.Recibe = c.id_cliente
            WHERE r.ID_Ruta = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Ruta);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $rutaSeleccionada = mysqli_fetch_assoc($result);
        } else {
            echo "ERROR: No se pudo obtener la información de la ruta. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT ID_Ruta, Inicio, Destino FROM rutas";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de la Ruta</title>
    <link rel="stylesheet" href="DetalleRuta.css">
    </head>
<body>

<div class="ruta-seleccionada-container">
    <h2>Seleccionar Ruta para Ver Detalles</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="ID_Ruta">Ruta:</label>
        <select id="ID_Ruta" name="ID_Ruta">
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    echo "<option value='" . $row["ID_Ruta"] . "'>" . $row["ID_Ruta"] . " - " . $row["Inicio"] . " - " . $row["Destino"] . "</option>";
                }
            } else {
                echo "<option>No hay rutas disponibles</option>";
            }
            ?>
        </select>
        <input type="submit" name="seleccionar" value="Ver Detalles">
    </form>
</div>

<?php if ($rutaSeleccionada): ?>
<div class="detalles-ruta-container">
    <h2>Detalles de la Ruta</h2>
    <p><strong>ID de Ruta:</strong> <?php echo $rutaSeleccionada['ID_Ruta']; ?></p>
    <p><strong>Inicio:</strong> <?php echo $rutaSeleccionada['Inicio']; ?></p>
    <p><strong>Destino:</strong> <?php echo $rutaSeleccionada['Destino']; ?></p>
    <p><strong>Fecha y Hora:</strong> <?php echo $rutaSeleccionada['Fecha_Y_Hora']; ?></p>
    <p><strong>Entrega (Chofer):</strong> <?php echo $rutaSeleccionada['Entrega']; ?></p>
    <p><strong>Recibe (Cliente):</strong> <?php echo $rutaSeleccionada['Recibe']; ?></p>
</div>
<?php endif; ?>

</body>
</html>

<?php mysqli_close($mysqli); ?>
