<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $ID_Servicio = $_POST["ID_Servicio"];

    $sql = "DELETE FROM servicio WHERE ID_Servicio = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Servicio);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Servicio eliminado exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo eliminar el servicio. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    } else {
        $mensaje = "ERROR: No se pudo preparar la consulta para eliminación.";
    }
}

$sql = "SELECT ID_Servicio, Tipo FROM servicio";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Servicio</title>
    <script type="text/javascript">
        function confirmarEliminacion() {
            var respuesta = confirm("¿Seguro que deseas eliminar este servicio?");
            if (respuesta) {
                return true;
            } else {
                return false;
            }
        }
    </script>
</head>
<body>

<h2>Eliminar Servicio</h2>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<form action="<?php echo htmlspecialchars($_ERVER["PHP_SELF"]); ?>" method="post" onsubmit="return confirmarEliminacion();">
    <label for="ID_Servicio">Seleccionar Servicio:</label>
    <select id="ID_Servicio" name="ID_Servicio" required>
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
    <input type="submit" name="eliminar" value="Eliminar">
</form>

</body>
</html>

<?php
mysqli_close($mysqli);
?>
