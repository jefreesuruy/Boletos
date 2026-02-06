<?php

session_start();
include("conexion.php");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $correo = $conexion->real_escape_string($_POST['correo']);
    $password = $conexion->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM usuarios WHERE correo='$correo' AND password='$password'";
    $resultado = $conexion->query($sql);

    if($resultado->num_rows>0){
        $usuario = $resultado->fetch_assoc();
        
        $_SESSION['nombre'] = $usuario['correo'];
        $_SESSION['rol'] = $usuario['rol'];

        header("Location: index.php");
    }else{
        header("Location: login.php?ERROR=1");
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesion</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">

</head>
<body class="login">
    <form action="login.php" method="post" class="formLogin">
        <h1>Iniciar Sesión</h1>
        <?php
            if(isset($_GET['ERROR']))
            {
                echo "<p><i>❌ Datos Incorrectos, intente nuevamente.</i></p>";
            }   
        ?>

        <label for="">Correo</label><br>
        <input type="email" name="correo" required><br><br>

        <label for="">Contraseña</label><br>
        <input type="password" name="password" required><br><br>
    
        <button type="submit" class="btnGuardar">Ingresar</button><br>

        <a href="form_usuarios.php" class="btnRegistarse">Registrarse</a>

    </form>
</body>
</html>