<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$unidadSeleccionada = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $N_Unidad = $_POST["N_Unidad"];

    $sql = "SELECT N_Unidad, Marca, Modelo, Placas, Chofer FROM unidades WHERE N_Unidad = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $N_Unidad);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $unidadSeleccionada = mysqli_fetch_assoc($result);
        } else {
            echo "ERROR: No se pudo obtener la información de la unidad. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT N_Unidad, Marca, Modelo FROM unidades";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de la Unidad</title>
</head>
<body>

<h2>Seleccionar Unidad para Ver Detalles</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="N_Unidad">Unidad:</label>
    <select id="N_Unidad" name="N_Unidad">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["N_Unidad"] . "'>N° " . $row["N_Unidad"] . " - " . $row["Marca"] . " " . $row["Modelo"] . "</option>";
            }
        } else {
            echo "<option>No hay unidades disponibles</option>";
        }
        ?>
    </select>
    <input type="submit" name="seleccionar" value="Ver Detalles">
</form>

<?php if ($unidadSeleccionada): ?>
    <h2>Detalles de la Unidad</h2>
    <p><strong>Número de Unidad:</strong> <?php echo $unidadSeleccionada['N_Unidad']; ?></p>
    <p><strong>Marca:</strong> <?php echo $unidadSeleccionada['Marca']; ?></p>
    <p><strong>Modelo:</strong> <?php echo $unidadSeleccionada['Modelo']; ?></p>
    <p><strong>Placas:</strong> <?php echo $unidadSeleccionada['Placas']; ?></p>
    <p><strong>Chofer:</strong> <?php echo $unidadSeleccionada['Chofer']; ?></p>
<?php endif; ?>

</body>
</html>

<?php mysqli_close($mysqli); ?>
