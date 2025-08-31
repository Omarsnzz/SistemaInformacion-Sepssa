<?php
session_start();

// Conexión a la base de datos
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    $ID_Cliente = $_POST["ID_Cliente"];
    $Nombre = $_POST["Nombre"];
    $RFC = $_POST["RFC"];
    $Correo = $_POST["Correo"];

    // Verificar si el ID_Cliente ya está registrado
    $sql = "SELECT ID_Cliente FROM clientes WHERE ID_Cliente = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID_Cliente);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $mensaje = "Este ID ya está dado de alta.";
        } else {
            // El ID_Cliente no está registrado, proceder con la inserción
            $sql = "INSERT INTO clientes (ID_Cliente, Nombre, RFC, Correo) VALUES (?, ?, ?, ?)";
            if ($stmt = mysqli_prepare($mysqli, $sql)) {
                mysqli_stmt_bind_param($stmt, "isss", $ID_Cliente, $Nombre, $RFC, $Correo);
                
                if (mysqli_stmt_execute($stmt)) {
                    $mensaje = "Cliente agregado exitosamente.";
                } else {
                    $mensaje = "ERROR: No se pudo agregar el cliente. " . mysqli_error($mysqli);
                }
            }
        }
        mysqli_stmt_close($stmt);
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Cliente</title>
</head>
<body>

<h2>Agregar Nuevo Cliente</h2>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="ID_Cliente">ID Cliente:</label>
    <input type="number" id="ID_Cliente" name="ID_Cliente" required><br><br>

    <label for="Nombre">Nombre:</label>
    <input type="text" id="Nombre" name="Nombre" required><br><br>

    <label for="RFC">RFC:</label>
    <input type="text" id="RFC" name="RFC" required><br><br>

    <label for="Correo">Correo:</label>
    <input type="email" id="Correo" name="Correo" required><br><br>

    <input type="submit" name="agregar" value="Agregar Cliente">
</form>

</body>
</html>

<?php mysqli_close($mysqli); ?>
