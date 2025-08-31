<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

// Verificación AJAX del ID de la ruta
if(isset($_POST['action']) && $_POST['action'] == 'verify_id_ruta') {
    $id_ruta = $_POST['id_ruta'];
    $query = "SELECT ID_Ruta FROM rutas WHERE ID_Ruta = ?";
    $stmt = mysqli_prepare($mysqli, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_ruta);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    echo mysqli_stmt_num_rows($stmt) > 0 ? "1" : "0";
    mysqli_stmt_close($stmt);
    mysqli_close($mysqli);
    exit;
}

$choferes = mysqli_query($mysqli, "SELECT N_Unidad, Chofer FROM Unidades");
$clientes = mysqli_query($mysqli, "SELECT id_cliente, nombre FROM clientes");

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['action'])) {
    $id_ruta = isset($_POST["id_ruta"]) ? $_POST["id_ruta"] : null;
    $inicio = $_POST["inicio"];
    $destino = $_POST["destino"];
    $fecha_y_hora = $_POST["fecha_y_hora"];
    $entrega = $_POST["entrega"];
    $recibe = $_POST["recibe"];

    // Verificar si el ID de la ruta ya existe
    $query = "SELECT ID_Ruta FROM rutas WHERE ID_Ruta = ?";
    $stmt = mysqli_prepare($mysqli, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_ruta);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {
        $mensaje = "El ID de la ruta ya está dado de alta.";
    } else {
        $sql = "INSERT INTO rutas (ID_Ruta, Inicio, Destino, Fecha_Y_Hora, Entrega, Recibe) VALUES (?, ?, ?, ?, ?, ?)";
        if ($stmt = mysqli_prepare($mysqli, $sql)) {
            mysqli_stmt_bind_param($stmt, "isssss", $id_ruta, $inicio, $destino, $fecha_y_hora, $entrega, $recibe);

            if (mysqli_stmt_execute($stmt)) {
                $mensaje = "Nueva ruta agregada exitosamente.";
            } else {
                $mensaje = "ERROR: No se pudo agregar la ruta. " . mysqli_error($mysqli);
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
    <title>Agregar Nueva Ruta</title>
    <link rel="stylesheet" href="AltasRutas.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
    $(document).ready(function(){
        $('#id_ruta').blur(function(){
            var idRuta = $(this).val();
            $.ajax({
                url: 'AltasRutas.php',
                method: 'POST',
                data: {id_ruta: idRuta, action: 'verify_id_ruta'},
                success: function(data) {
                    if(data === "1"){
                        alert("El ID de la ruta ya está dado de alta.");
                        $('#id_ruta').val('');
                    }
                }
            });
        });
    });
    </script>
</head>
<body>

<div class="altas-rutas-container"> <!-- Contenedor del formulario -->
    <h2>Agregar Nueva Ruta</h2>
    <?php if($mensaje != ''): ?>
    <p><?php echo $mensaje; ?></p>
    <?php endif; ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <label for="id_ruta">ID Ruta:</label>
        <input type="number" id="id_ruta" name="id_ruta" required><br><br>
        <label for="inicio">Inicio:</label>
        <input type="text" id="inicio" name="inicio" required><br><br>
        <label for="destino">Destino:</label>
        <input type="text" id="destino" name="destino" required><br><br>
        <label for="fecha_y_hora">Fecha y Hora:</label>
        <input type="datetime-local" id="fecha_y_hora" name="fecha_y_hora" required><br><br>
        <label for="entrega">Entrega (Chofer):</label>
        <select id="entrega" name="entrega" required>
            <?php while ($chofer = mysqli_fetch_assoc($choferes)) {
                echo "<option value='{$chofer['N_Unidad']}'>{$chofer['Chofer']}</option>";
            } ?>
        </select><br><br>
        <label for="recibe">Recibe (Cliente):</label>
        <select id="recibe" name="recibe" required>
            <?php while ($cliente = mysqli_fetch_assoc($clientes)) {
                echo "<option value='{$cliente['id_cliente']}'>{$cliente['nombre']}</option>";
            } ?>
        </select><br><br>
        <input type="submit" value="Agregar Ruta">
    </form>
</div>

</body>
</html>
