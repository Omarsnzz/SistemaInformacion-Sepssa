<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["eliminar"])) {
    $ID_Ruta = $_POST["ID_Ruta"];

    $sql = "DELETE FROM rutas WHERE ID_Ruta = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Ruta);
        if (mysqli_stmt_execute($stmt)) {
            // Redirigir después de eliminar con éxito
            header('Location: http://localhost/Menu/MenuRutas.html' . '?mensaje=Ruta eliminada exitosamente.');
            exit();
        } else {
            $mensaje = "ERROR: No se pudo eliminar la ruta. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    } else {
        $mensaje = "ERROR: No se pudo preparar la consulta para eliminación.";
    }
}

if(isset($_GET['mensaje'])) {
    $mensaje = $_GET['mensaje'];
}

$sql = "SELECT ID_Ruta, Inicio, Destino FROM rutas";
$result = mysqli_query($mysqli, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Ruta</title>
    <link rel="stylesheet" href="BajasRutas.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript">
        function confirmarEliminacion() {
            var respuesta = confirm("¿Seguro que deseas eliminar esta ruta?");
            if (respuesta) {
                return true;
            } else {
                return false;
            }
        }
    </script>
</head>
<body>

<div class="bajas-rutas-container">
    <h2>Eliminar Ruta</h2>

    <?php if (!empty($mensaje)): ?>
        <div><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" onsubmit="return confirmarEliminacion();">
        <label for="ID_Ruta">Seleccionar Ruta:</label>
        <select id="ID_Ruta" name="ID_Ruta" required>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    // Se agrega el ID de la ruta al texto de la opción
                    echo "<option value='" . $row["ID_Ruta"] . "'>" . $row["ID_Ruta"] . " - " . $row["Inicio"] . " a " . $row["Destino"] . "</option>";
                }
            } else {
                echo "<option>No hay rutas disponibles</option>";
            }
            ?>
        </select>
        <input type="submit" name="eliminar" value="Eliminar">
    </form>
</div>
<body style="margin: 0; padding: 0; background: url('Imagenes/BackBajaRuta.webp') no-repeat center center fixed; background-size: cover; font: 600 16px/18px 'Open Sans', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center;">
</body>
</html>

<?php
mysqli_close($mysqli);
?>