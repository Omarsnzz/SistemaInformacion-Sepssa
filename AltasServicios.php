<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

// Verificación AJAX del ID de servicio
if(isset($_POST['action']) && $_POST['action'] == 'verify_id_servicio') {
    $id_servicio = $_POST['id_servicio'];
    $query = "SELECT ID_Servicio FROM servicio WHERE ID_Servicio = ?";
    $stmt = mysqli_prepare($mysqli, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_servicio);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    echo mysqli_stmt_num_rows($stmt) > 0 ? "1" : "0";
    mysqli_stmt_close($stmt);
    mysqli_close($mysqli);
    exit;
}

// Consultar N_Unidad de la tabla Unidades para llenar el <select>
$unidades = mysqli_query($mysqli, "SELECT N_Unidad FROM unidades");

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['action'])) {
    $id_servicio = isset($_POST["id_servicio"]) ? $_POST["id_servicio"] : null;
    $n_unidad = $_POST["n_unidad"];
    $tipo = $_POST["tipo"];
    $fechaInicio = $_POST["fechaInicio"];
    $fechaEntrega = $_POST["fechaEntrega"];

    // Verificar si el ID del servicio ya existe
    $query = "SELECT ID_Servicio FROM servicio WHERE ID_Servicio = ?";
    $stmt = mysqli_prepare($mysqli, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_servicio);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $mensaje = "El ID del servicio ya está dado de alta.";
    } else {
        $sql = "INSERT INTO servicio (ID_Servicio, N_Unidad, Tipo, FechaInicio, FechaEntrega) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = mysqli_prepare($mysqli, $sql)) {
            mysqli_stmt_bind_param($stmt, "iisss", $id_servicio, $n_unidad, $tipo, $fechaInicio, $fechaEntrega);

            if (mysqli_stmt_execute($stmt)) {
                $mensaje = "Nuevo servicio agregado exitosamente.";
            } else {
                $mensaje = "ERROR: No se pudo agregar el servicio. " . mysqli_error($mysqli);
            }
        }
    }
    mysqli_stmt_close($stmt);
}

mysqli_close($mysqli);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Nuevo Servicio</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
$(document).ready(function(){
    $('#id_servicio').blur(function(){
        var idServicio = $(this).val();
        $.ajax({
            url: 'AltasServicios.php', // Asegúrate de que la URL sea correcta en tu caso
            method: 'POST',
            data: {id_servicio: idServicio, action: 'verify_id_servicio'},
            success: function(data) {
                if(data === "1"){
                    alert("El ID del servicio ya está dado de alta.");
                    $('#id_servicio').val(''); // Limpia el campo ID Servicio
                }
            }
        });
    });
});
</script>
</head>
<body>

<h2>Agregar Nuevo Servicio</h2>
<?php if($mensaje != ''): ?>
<p><?php echo $mensaje; ?></p>
<?php endif; ?>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="id_servicio">ID Servicio:</label>
    <input type="number" id="id_servicio" name="id_servicio" required><br><br>

    <label for="n_unidad">N Unidad:</label>
    <select id="n_unidad" name="n_unidad" required>
        <?php while ($unidad = mysqli_fetch_assoc($unidades)) {
            echo "<option value='{$unidad['N_Unidad']}'>{$unidad['N_Unidad']}</option>";
        } ?>
    </select><br><br>

    <label for="tipo">Tipo:</label>
    <input type="text" id="tipo" name="tipo" required><br><br>

    <label for="fechaInicio">Fecha Inicio:</label>
    <input type="date" id="fechaInicio" name="fechaInicio" required><br><br>

    <label for="fechaEntrega">Fecha Entrega:</label>
    <input type="date" id="fechaEntrega" name="fechaEntrega" required><br><br>

    <input type="submit" value="Agregar Servicio">
</form>

</body>
</html>
