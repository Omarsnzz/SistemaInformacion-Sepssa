<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $ID_Mantenimiento = $_POST["ID_Mantenimiento"];

    $sql = "DELETE FROM mantenimiento WHERE ID_Mantenimiento = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Mantenimiento);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Mantenimiento eliminado exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo eliminar el mantenimiento. " . mysqli_error($mysqli);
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
    <title>Eliminar Mantenimiento</title>
    <script type="text/javascript">
        function confirmarEliminacion() {
            var respuesta = confirm("¿Seguro que deseas eliminar este mantenimiento?");
            if (respuesta) {
                return true;
            } else {
                return false;
            }
        }
    </script>
</head>
<body>

<h2>Eliminar Mantenimiento</h2>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" onsubmit="return confirmarEliminacion();">
    <label for="ID_Mantenimiento">Seleccionar Mantenimiento:</label>
    <select id="ID_Mantenimiento" name="ID_Mantenimiento" required>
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
    <input type="submit" name="eliminar" value="Eliminar">
</form>

</body>
</html>

<?php mysqli_close($mysqli); ?>
