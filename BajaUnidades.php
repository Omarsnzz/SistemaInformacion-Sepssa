<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $N_Unidad = $_POST["N_Unidad"];

    $sql = "DELETE FROM unidades WHERE N_Unidad = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $N_Unidad);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Unidad eliminada exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo eliminar la unidad. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    } else {
        $mensaje = "ERROR: No se pudo preparar la consulta para eliminación.";
    }
}

$sql = "SELECT N_Unidad, Marca, Modelo FROM unidades";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Unidad</title>
    <script type="text/javascript">
        function confirmarEliminacion() {
            var respuesta = confirm("¿Seguro que deseas eliminar esta unidad?");
            if (respuesta) {
                return true;
            } else {
                return false;
            }
        }
    </script>
</head>
<body>

<h2>Eliminar Unidad</h2>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" onsubmit="return confirmarEliminacion();">
    <label for="N_Unidad">Seleccionar Unidad:</label>
    <select id="N_Unidad" name="N_Unidad" required>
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
    <input type="submit" name="eliminar" value="Eliminar">
</form>

</body>
</html>

<?php
mysqli_close($mysqli);
?>
