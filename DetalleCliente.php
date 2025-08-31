<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$clienteSeleccionado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["verDetalle"])) {
    $ID_Cliente = $_POST["ID_Cliente"];

    $sql = "SELECT * FROM clientes WHERE ID_Cliente = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Cliente);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $clienteSeleccionado = mysqli_fetch_assoc($result);
        } else {
            echo "ERROR: No se pudo obtener la información del cliente. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
}

$sql = "SELECT ID_Cliente, Nombre FROM clientes";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles del Cliente</title>
</head>
<body>

<h2>Seleccionar Cliente para Ver Detalles</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="ID_Cliente">Cliente:</label>
    <select id="ID_Cliente" name="ID_Cliente">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["ID_Cliente"] . "'>" . $row["Nombre"] . "</option>";
            }
        } else {
            echo "<option>No hay clientes disponibles</option>";
        }
        ?>
    </select>
    <input type="submit" name="verDetalle" value="Ver Detalle">
</form>

<?php if ($clienteSeleccionado): ?>
    <h2>Detalles del Cliente</h2>
    <p><strong>ID_Cliente:</strong> <?php echo $clienteSeleccionado['ID_Cliente']; ?></p>
    <p><strong>Nombre:</strong> <?php echo $clienteSeleccionado['Nombre']; ?></p>
    <p><strong>RFC:</strong> <?php echo $clienteSeleccionado['RFC']; ?></p>
    <p><strong>Correo:</strong> <?php echo $clienteSeleccionado['Correo']; ?></p>
<?php endif; ?>

</body>
</html>

<?php mysqli_close($mysqli); ?>
