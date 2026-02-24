<?php
session_start();
include 'conexion.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['contraseña'];

    $sql = "SELECT u.*, r.nombre AS rol
            FROM usuarios u
            JOIN roles r ON u.rol_id = r.id
            WHERE correo = '$usuario' AND password = '$password'";

    $resultado = $conexion->query($sql);

    if ($resultado->num_rows === 1) {
        $_SESSION['usuario'] = $resultado->fetch_assoc();
        $rol = $_SESSION['usuario']['rol'];
        if ($rol == 'superadmin') {
            header("Location: super.php");
        } elseif ($rol == 'gerente') {
            header("Location: admin.php");
        } else {
            header("Location: empleado.php");
        }
        exit();
;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Electronic Master - Login</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link href="styles/styles.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Workbench&display=swap" rel="stylesheet">
</head>
<body> <!--Información que se ve-cuerpo-->
    <div class="contenedor-login">
        <div class="lado-izquierdo">
        <img src="img/master.jpeg" class="logo" alt="Logo Electronic Master">
        <h1 class="titulo">ELECTRONIC MASTER</h1>
        <p class="slogan">La tecnología que cambia tu mundo</p>
    </div>


    <div class="lado-derecho">
        <form class="formulario" method="POST" action="">
            <label>Usuario</label>
            <input type="text" name="usuario" required>

            <label>Contraseña</label>
            <input type="password" name="contraseña" required>

            <?php if ($error): ?>
                <p class="error"><?= $error ?></p>
            <?php endif; ?>

            <button type="submit" class="boton-login">Entrar</button>
        </form>
    </div>

</div>
</body>
</html>
