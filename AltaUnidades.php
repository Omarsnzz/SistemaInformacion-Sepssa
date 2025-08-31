<?php
session_start();

$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

// Verificación AJAX del N_Unidad
if(isset($_POST['action']) && $_POST['action'] == 'verify_n_unidad') {
    $n_unidad = $_POST['n_unidad'];
    $query = "SELECT N_Unidad FROM unidades WHERE N_Unidad = ?";
    $stmt = mysqli_prepare($mysqli, $query);
    mysqli_stmt_bind_param($stmt, "i", $n_unidad);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    echo mysqli_stmt_num_rows($stmt) > 0 ? "1" : "0";
    mysqli_stmt_close($stmt);
    mysqli_close($mysqli);
    exit;
}

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['action'])) {
    $n_unidad = $_POST["n_unidad"];
    $marca = $_POST["marca"];
    $modelo = $_POST["modelo"];
    $placas = $_POST["placas"];
    $chofer = $_POST["chofer"];

    // Verificar si el N_Unidad ya existe se movió a la sección AJAX
    $sql = "INSERT INTO unidades (N_Unidad, Marca, Modelo, Placas, Chofer) VALUES (?, ?, ?, ?, ?)";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "issss", $n_unidad, $marca, $modelo, $placas, $chofer);

        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Nueva unidad agregada exitosamente.";
        } else {
            $mensaje = "ERROR: No se pudo agregar la unidad. " . mysqli_error($mysqli);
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
    <title>Agregar Nueva Unidad</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
    $(document).ready(function(){
        $('#n_unidad').blur(function(){
            var nUnidad = $(this).val();
            $.ajax({
                url: '<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>', // Usar PHP_SELF para la misma página
                method: 'POST',
                data: {n_unidad: nUnidad, action: 'verify_n_unidad'},
                success: function(data) {
                    if(data === "1"){
                        alert("El número de unidad ya está dado de alta.");
                        $('#n_unidad').val(''); // Limpia el campo N_Unidad
                    }
                }
            });
        });
    });
    </script>
</head>
<body>

<h2>Agregar Nueva Unidad</h2>
<?php if($mensaje != ''): ?>
<p><?php echo $mensaje; ?></p>
<?php endif; ?>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="n_unidad">N Unidad:</label>
    <input type="number" id="n_unidad" name="n_unidad" required><br><br>

    <label for="marca">Marca:</label>
    <input type="text" id="marca" name="marca" required><br><br>

    <label for="modelo">Modelo:</label>
    <input type="text" id="modelo" name="modelo" required><br><br>

    <label for="placas">Placas:</label>
    <input type="text" id="placas" name="placas" required><br><br>

    <label for="chofer">Chofer:</label>
    <input type="text" id="chofer" name="chofer" required><br><br>

    <input type="submit" value="Agregar Unidad">
</form>

</body>
</html>
