<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";
$rutaSeleccionada = null;

// Consulta para obtener los choferes y clientes
$choferes = mysqli_query($mysqli, "SELECT N_Unidad, Chofer FROM Unidades");
$clientes = mysqli_query($mysqli, "SELECT id_cliente, nombre FROM clientes");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar"])) {
    $ID_Ruta = $_POST["ID_Ruta"];
    $Inicio = $_POST["Inicio"];
    $Destino = $_POST["Destino"];
    $Fecha_Y_Hora = $_POST["Fecha_Y_Hora"];
    $Entrega = $_POST["Entrega"];
    $Recibe = $_POST["Recibe"];

    $sql = "UPDATE rutas SET Inicio=?, Destino=?, Fecha_Y_Hora=?, Entrega=?, Recibe=? WHERE ID_Ruta=?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "sssssi", $Inicio, $Destino, $Fecha_Y_Hora, $Entrega, $Recibe, $ID_Ruta);
        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Ruta actualizada exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo actualizar la ruta. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $ID_Ruta = $_POST["ID_Ruta"];

    $sql = "SELECT * FROM rutas WHERE ID_Ruta = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Ruta);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $rutaSeleccionada = mysqli_fetch_assoc($result);
        } else {
            $mensaje = "ERROR: No se pudo obtener la información de la ruta. " . mysqli_error($mysqli);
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
    <title>Editar Ruta</title>
    <link rel="stylesheet" href="EditarRuta.css">
    <script type="text/javascript">
        function confirmarEdicion() {
            return confirm("¿Seguro que quieres editar esta ruta?");
        }
    </script>
</head>
<body>

<div class="seleccionar-ruta-container">
    <h2>Seleccionar Ruta para Editar</h2>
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
        <input type="submit" name="seleccionar" value="Seleccionar">
    </form>
</div>

<?php if (!empty($mensaje)): ?>
    <div class="mensaje"><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if ($rutaSeleccionada): ?>
    <div class="editar-rutas-container">
        <h2>Editar Ruta</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" onsubmit="return confirmarEdicion();">
            <input type="hidden" name="ID_Ruta" value="<?php echo $rutaSeleccionada['ID_Ruta']; ?>">
            <label for="Inicio">Inicio:</label>
            <input type="text" id="Inicio" name="Inicio" value="<?php echo $rutaSeleccionada['Inicio']; ?>" required>
            <label for="Destino">Destino:</label>
            <input type="text" id="Destino" name="Destino" value="<?php echo $rutaSeleccionada['Destino']; ?>" required>
            <label for="Fecha_Y_Hora">Fecha y Hora:</label>
            <input type="datetime-local" id="Fecha_Y_Hora" name="Fecha_Y_Hora" value="<?php echo date('Y-m-d\TH:i', strtotime($rutaSeleccionada['Fecha_Y_Hora'])); ?>" required>
            <label for="Entrega">Entrega (Chofer):</label>
            <select id="Entrega" name="Entrega" required>
                <?php while ($chofer = mysqli_fetch_assoc($choferes)) {
                    echo "<option value='{$chofer['N_Unidad']}'" . ($rutaSeleccionada['Entrega'] == $chofer['N_Unidad'] ? " selected" : "") . ">{$chofer['Chofer']}</option>";
                } ?>
            </select>
            <label for="Recibe">Recibe (Cliente):</label>
            <select id="Recibe" name="Recibe" required>
                <?php while ($cliente = mysqli_fetch_assoc($clientes)) {
                    echo "<option value='{$cliente['id_cliente']}'" . ($rutaSeleccionada['Recibe'] == $cliente['id_cliente'] ? " selected" : "") . ">{$cliente['nombre']}</option>";
                } ?>
            </select>
            <input type="submit" name="editar" value="Guardar Cambios">
        </form>
    </div>
<?php endif; ?>
<body style="margin: 0; padding: 0; background: url('Imagenes/BackEditarRuta.webp') no-repeat center center fixed; background-size: cover; font: 600 16px/18px 'Open Sans', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center;">
</body>
</html>

<?php mysqli_close($mysqli); ?>
