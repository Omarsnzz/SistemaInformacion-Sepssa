<?php
// Inicia la sesión PHP para manejar la sesión del usuario
session_start();

// Conectar a la base de datos
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}

$mensaje = "";

// Verificar si el formulario ha sido enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los valores del formulario
    $ID = $_POST["ID"];
    $Usuario = $_POST["Usuario"];
    $Password = $_POST["Password"]; // Mantener la contraseña en texto plano
    $Correo = $_POST["Correo"];

    // Verificar si el ID ya está dado de alta
    $sql = "SELECT ID FROM administradores WHERE ID = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID);
        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_store_result($stmt);
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $mensaje = "ERROR: Ya existe un administrador con ese ID.";
            } else {
                // El ID no está en uso, proceder con la inserción
                $sql = "INSERT INTO administradores (ID, Usuario, Password, Correo) VALUES (?, ?, ?, ?)";
                if ($stmt = mysqli_prepare($mysqli, $sql)) {
                    mysqli_stmt_bind_param($stmt, "isss", $ID, $Usuario, $Password, $Correo);
                    if (mysqli_stmt_execute($stmt)) {
                        $mensaje = "Nuevo administrador registrado exitosamente.";
                    } else {
                        $mensaje = "ERROR: No se pudo registrar el administrador. " . mysqli_error($mysqli);
                    }
                } else {
                    $mensaje = "ERROR: No se pudo preparar la consulta para inserción.";
                }
            }
        } else {
            $mensaje = "ERROR: No se pudo ejecutar la consulta de verificación.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $mensaje = "ERROR: No se pudo preparar la consulta de verificación.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alta de Nuevo Administrador</title>
    <style>
        /* Estilos omitidos para brevedad */
    </style>
</head>
<body>

<?php if (!empty($mensaje)): ?>
    <div><?php echo $mensaje; ?></div>
<?php endif; ?>

<h2>Alta de Nuevo Administrador</h2>

<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="ID">ID:</label><br>
    <input type="text" id="ID" name="ID" required><br>
    <label for="Usuario">Usuario:</label><br>
    <input type="text" id="Usuario" name="Usuario" required><br>
    <label for="Password">Password:</label><br>
    <input type="password" id="Password" name="Password" required><br>
    <label for="Correo">Correo:</label><br>
    <input type="email" id="Correo" name="Correo" required><br><br>
    <input type="submit" value="Registrar">
</form>

</body>
</html>

<?php
mysqli_close($mysqli);
?>
