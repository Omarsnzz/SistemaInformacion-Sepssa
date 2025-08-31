<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";
$unidadSeleccionada = null;

// Consulta para obtener los choferes
$choferes = mysqli_query($mysqli, "SELECT N_Unidad, Chofer FROM Unidades");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar"])) {
    $N_Unidad = $_POST["N_Unidad"];
    $marca = $_POST["marca"];
    $modelo = $_POST["modelo"];
    $placas = $_POST["placas"];
    $chofer = $_POST["chofer"];

    $sql = "UPDATE unidades SET Marca=?, Modelo=?, Placas=?, Chofer=? WHERE N_Unidad=?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "ssssi", $marca, $modelo, $placas, $chofer, $N_Unidad);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Información de la unidad actualizada exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo actualizar la información de la unidad. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $N_Unidad = $_POST["N_Unidad"];

    $sql = "SELECT * FROM unidades WHERE N_Unidad = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $N_Unidad);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $unidadSeleccionada = mysqli_fetch_assoc($result);
        } else {
            $mensaje = "ERROR: No se pudo obtener la información de la unidad. " . mysqli_error($mysqli);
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
    <title>Editar Información de la Unidad</title>
</head>
<body>

<h2>Seleccionar Unidad para Editar</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="N_Unidad">Unidad:</label>
    <select id="N_Unidad" name="N_Unidad">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["N_Unidad"] . "'>" . $row["N_Unidad"] . " - " . $row["Marca"] . " " . $row["Modelo"] . "</option>";
            }
        } else {
            echo "<option>No hay unidades disponibles</option>";
        }
        ?>
    </select>
    <input type="submit" name="seleccionar" value="Seleccionar">
</form>

<?php if ($unidadSeleccionada): ?>
    <h2>Editar Información de la Unidad</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" name="N_Unidad" value="<?php echo $unidadSeleccionada['N_Unidad']; ?>">
        <label for="marca">Marca:</label>
        <input type="text" id="marca" name="marca" value="<?php echo $unidadSeleccionada['Marca']; ?>" required><br><br>
        <label for="modelo">Modelo:</label>
        <input type="text" id="modelo" name="modelo" value="<?php echo $unidadSeleccionada['Modelo']; ?>" required><br><br>
        <label for="placas">Placas:</label>
        <input type="text" id="placas" name="placas" value="<?php echo $unidadSeleccionada['Placas']; ?>" required><br><br>
        <label for="chofer">Chofer:</label>
        <select id="chofer" name="chofer" required>
            <?php while ($row = mysqli_fetch_assoc($choferes)) {
                echo "<option value='{$row['N_Unidad']}'" . ($unidadSeleccionada['Chofer'] == $row['N_Unidad'] ? " selected" : "") . ">{$row['Chofer']}</option>";
            } ?>
        </select><br><br>
        <input type="submit" name="editar" value="Guardar Cambios">
    </form>
<?php endif; ?>

<?php if (!empty($mensaje)): ?>
    <p><?php echo $mensaje; ?></p>
<?php endif; ?>

</body>
</html>

<?php mysqli_close($mysqli); ?>
