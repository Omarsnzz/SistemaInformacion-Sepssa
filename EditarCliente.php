<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";
$clienteSeleccionado = null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar"])) {
    $ID_Cliente = $_POST["ID_Cliente"];
    $Nombre = $_POST["Nombre"];
    $RFC = $_POST["RFC"];
    $Correo = $_POST["Correo"];

    $sql = "UPDATE clientes SET Nombre=?, RFC=?, Correo=? WHERE ID_Cliente=?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "sssi", $Nombre, $RFC, $Correo, $ID_Cliente);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Cliente actualizado exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo actualizar el cliente. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $ID_Cliente = $_POST["ID_Cliente"];

    $sql = "SELECT * FROM clientes WHERE ID_Cliente = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Cliente);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $clienteSeleccionado = mysqli_fetch_assoc($result);
        } else {
            $mensaje = "ERROR: No se pudo obtener la información del cliente. " . mysqli_error($mysqli);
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
    <title>Editar Cliente</title>
</head>
<body>

<h2>Seleccionar Cliente para Editar</h2>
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
    <input type="submit" name="seleccionar" value="Seleccionar">
</form>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if ($clienteSeleccionado): ?>
    <h2>Editar Cliente</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" name="ID_Cliente" value="<?php echo $clienteSeleccionado['ID_Cliente']; ?>">
        <label for="Nombre">Nombre:</label>
        <input type="text" id="Nombre" name="Nombre" value="<?php echo $clienteSeleccionado['Nombre']; ?>" required>
        <label for="RFC">RFC:</label>
        <input type="text" id="RFC" name="RFC" value="<?php echo $clienteSeleccionado['RFC']; ?>" required>
        <label for="Correo">Correo:</label>
        <input type="email" id="Correo" name="Correo" value="<?php echo $clienteSeleccionado['Correo']; ?>" required>
        <input type="submit" name="editar" value="Guardar Cambios">
    </form>
<?php endif; ?>

</body>
</html>

<?php mysqli_close($mysqli); ?>
