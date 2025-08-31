<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $ID = $_POST["ID"];

    $sql = "DELETE FROM administradores WHERE ID = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Administrador eliminado exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo eliminar el administrador. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    } else {
        $mensaje = "ERROR: No se pudo preparar la consulta para eliminación.";
    }
}

$sql = "SELECT ID, Usuario FROM administradores";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Administrador</title>
</head>
<body>

<h2>Eliminar Administrador</h2>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="ID">Seleccionar Administrador:</label>
    <select id="ID" name="ID" required>
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["ID"] . "'>" . $row["Usuario"] . "</option>";
            }
        } else {
            echo "<option>No hay administradores disponibles</option>";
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
