<?php
session_start();

// Inicializar las variables de sesión como arreglos si no existen previamente
if (!isset($_SESSION['intento_login']) || !is_array($_SESSION['intento_login'])) {
    $_SESSION['intento_login'] = [];
}

if (!isset($_SESSION['tiempo_bloqueo']) || !is_array($_SESSION['tiempo_bloqueo'])) {
    $_SESSION['tiempo_bloqueo'] = [];
}

$error_login = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["Usuario"]) && isset($_POST["Password"])) {
        $Usuario = $_POST["Usuario"];
        $Password = $_POST["Password"];

        // Verificar si el usuario está bloqueado antes de intentar iniciar sesión
        if (isset($_SESSION['tiempo_bloqueo'][$Usuario]) && time() < $_SESSION['tiempo_bloqueo'][$Usuario]) {
            $error_login = "Has excedido el número de intentos. El usuario será desbloqueado dentro de un minuto.";
        } else {
            $mysqli = mysqli_connect("localhost", "root", "", "Sepssa");
            if ($mysqli === false) {
                die("ERROR: No se pudo conectar. " . mysqli_connect_error());
            }

            $sql = "SELECT Usuario, Password, Correo FROM administradores WHERE Usuario = ?";

            if ($stmt = mysqli_prepare($mysqli, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $Usuario);

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);

                    if (mysqli_stmt_num_rows($stmt) == 1) {
                        mysqli_stmt_bind_result($stmt, $UsuarioResultado, $PasswordResultado, $CorreoResultado);

                        if (mysqli_stmt_fetch($stmt)) {
                            if ($Password == $PasswordResultado) {
                                $_SESSION["loggedin"] = true;
                                $_SESSION["usuario"] = $UsuarioResultado;
                                unset($_SESSION['intento_login'][$Usuario]);
                                unset($_SESSION['tiempo_bloqueo'][$Usuario]);

                                header("Location: inicio.html");
                                exit;
                            } else {
                                $_SESSION['intento_login'][$Usuario] = ($_SESSION['intento_login'][$Usuario] ?? 0) + 1;
                                $intentos_restantes = 3 - $_SESSION['intento_login'][$Usuario];
                                $error_login = "Contraseña incorrecta. Te quedan $intentos_restantes intento(s).";

                                if ($_SESSION['intento_login'][$Usuario] >= 3) {
                                    $_SESSION['tiempo_bloqueo'][$Usuario] = time() + 10;
                                    $error_login = "Has excedido el número de intentos. El usuario será desbloqueado dentro de 10 segundos.";
                                    $_SESSION['intento_login'][$Usuario] = 0;
                                }
                            }
                        }
                    } else {
                        $error_login = "El usuario ingresado no está registrado.";
                    }
                } else {
                    echo "Oops! Algo salió mal. Por favor, intenta de nuevo más tarde.";
                }

                mysqli_stmt_close($stmt);
            }

            mysqli_close($mysqli);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>

<div class="login-container">
    <h2>Iniciar Sesión</h2>

    <?php
    if (!empty($error_login)) {
        echo '<div style="color: red;">' . $error_login . '</div>';
    }
    ?>

    <form action="" method="POST">
        <label for="Usuario">Usuario:</label><br>
        <input type="text" id="Usuario" name="Usuario" required><br>
        <label for="Password">Contraseña:</label><br>
        <input type="password" id="Password" name="Password" required><br>
        <div class="submit-container">
            <input type="submit" value="Entrar">
        </div>
    </form>
</div>

</body>
</html>

