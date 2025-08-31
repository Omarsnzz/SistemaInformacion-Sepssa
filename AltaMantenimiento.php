<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";

// Obtener todas las unidades de la tabla "Unidades"
$consultaUnidades = "SELECT N_Unidad FROM Unidades";
$resultadoUnidades = mysqli_query($mysqli, $consultaUnidades);

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    $ID_Mantenimiento = $_POST["ID_Mantenimiento"];
    $FechaHoraSERV = $_POST["FechaHoraSERV"];
    $FechaEntrega = $_POST["FechaEntrega"];
    $N_Unidad = $_POST["N_Unidad"];

    // Verificar si el ID_Mantenimiento ya está registrado
    $sql = "SELECT ID_Mantenimiento FROM mantenimiento WHERE ID_Mantenimiento = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Mantenimiento);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $mensaje = "ID de mantenimiento ya está registrado.";
        } else {
            // Proceder con la inserción del nuevo mantenimiento
            $sqlInsercion = "INSERT INTO mantenimiento (ID_Mantenimiento, FechaHoraSERV, FechaEntrega, N_Unidad) VALUES (?, ?, ?, ?)";
            if ($stmtInsercion = mysqli_prepare($mysqli, $sqlInsercion)) {
                mysqli_stmt_bind_param($stmtInsercion, "isss", $ID_Mantenimiento, $FechaHoraSERV, $FechaEntrega, $N_Unidad);
                if (mysqli_stmt_execute($stmtInsercion)) {
                    $mensaje = "Mantenimiento agregado exitosamente.";
                } else {
                    $mensaje = "ERROR: No se pudo agregar el mantenimiento. " . mysqli_error($mysqli);
                }
            }
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Mantenimiento</title>
</head>
<body>

<h2>Agregar Nuevo Mantenimiento</h2>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="ID_Mantenimiento">ID Mantenimiento:</label>
    <input type="number" id="ID_Mantenimiento" name="ID_Mantenimiento" required><br><br>

    <label for="FechaHoraSERV">Fecha y Hora del Servicio:</label>
    <input type="datetime-local" id="FechaHoraSERV" name="FechaHoraSERV" required><br><br>

    <label for="FechaEntrega">Fecha de Entrega:</label>
    <input type="date" id="FechaEntrega" name="FechaEntrega" required><br><br>

    <label for="N_Unidad">Número de Unidad:</label>
    <select id="N_Unidad" name="N_Unidad" required>
        <?php 
        if (mysqli_num_rows($resultadoUnidades) > 0) {
            while($unidad = mysqli_fetch_assoc($resultadoUnidades)) {
                echo "<option value='" . $unidad["N_Unidad"] . "'>" . $unidad["N_Unidad"] . "</option>";
            }
        } else {
            echo "<option>No hay unidades disponibles</option>";
        }
        ?>
    </select><br><br>

    <input type="submit" name="agregar" value="Agregar Mantenimiento">
</form>

</body>
</html>

<?php mysqli_close($mysqli); ?>