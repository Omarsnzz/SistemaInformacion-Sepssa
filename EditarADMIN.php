<?php
session_start();
$mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
if ($mysqli === false) {
    die("ERROR: No se pudo conectar. " . mysqli_connect_error());
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["editar"])) {
    $ID = $_POST["ID"];
    $Usuario = $_POST["Usuario"];
    $Password = $_POST["Password"];
    $Correo = $_POST["Correo"];

    $sql = "UPDATE administradores SET Usuario=?, Password=?, Correo=? WHERE ID=?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "sssi", $Usuario, $Password, $Correo, $ID);
        if (mysqli_stmt_execute($stmt)) {
            echo "Información del administrador actualizada exitosamente.";
        } else {
            echo "ERROR: No se pudo actualizar la información del administrador. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
    }
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["seleccionar"])) {
    $ID = $_POST["ID"];

    $sql = "SELECT * FROM administradores WHERE ID = ?";
    if ($stmt = mysqli_prepare($mysqli, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $ID);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            $admin = mysqli_fetch_assoc($result);
        } else {
            echo "ERROR: No se pudo obtener la información del administrador. " . mysqli_error($mysqli);
        }
        mysqli_stmt_close($stmt);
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
    <title>Editar Administrador</title>
</head>
<body>

<h2>Seleccionar Administrador para Editar</h2>
<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <label for="ID">Administrador:</label>
    <select id="ID" name="ID">
        <?php 
        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                echo "<option value='" . $row["ID"] . "'" . (isset($ID) && $ID == $row["ID"] ? " selected" : "") . ">" . $row["Usuario"] . "</option>";
            }
        } else {
            echo "<option>No hay administradores disponibles</option>";
        }
        ?>
    </select>
    <input type="submit" name="seleccionar" value="Seleccionar">
</form>

<?php if (isset($_POST["seleccionar"]) && isset($admin)): ?>
    <h2>Editar Administrador</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <input type="hidden" name="ID" value="<?php echo $admin['ID']; ?>">
        <label for="Usuario">Usuario:</label>
        <input type="text" id="Usuario" name="Usuario" value="<?php echo $admin['Usuario']; ?>">
        <label for="Password">Password:</label>
        <input type="password" id="Password" name="Password" value="<?php echo $admin['Password']; ?>"> <!-- Mostrar contraseña en texto plano no es recomendable -->
        <label for="Correo">Correo:</label>
        <input type="email" id="Correo" name="Correo" value="<?php echo $admin['Correo']; ?>">
        <input type="submit" name="editar" value="Guardar Cambios">
    </form>
<?php endif; ?>

</body>
</html>

<?php mysqli_close($mysqli); ?>
