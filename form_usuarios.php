<?php
$apiUrl = "http://localhost/EjemplosPHP/OCTUBRE/29-10-2025%20BD%20BOLETOS/api_usuarios.php";

$mensaje = "";

// CREAR
if($_SERVER['REQUEST_METHOD']=== 'POST')
{
    $data=[
        "usuario" => $_POST['usuario'],
        "correo" => $_POST['correo'],
        "password" => $_POST['password'],
        "rol" => "visitante"
    ];

    $options = [
        'http' => [
            'header' => "Content-Type: application/json \r\n",
            'method' => 'POST',
            'content' => json_encode($data),
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($apiUrl, false, $context);

    if($result === FALSE){
        $mensaje = "⚠️ Error al conectar con el servidor.";
    }else{
        $response = json_decode($result,true);

        if(isset($response['success']) && $response['success']){
            $mensaje = "✅ Registro exitoso. ¡Ya puedes iniciar sesión!";
        }elseif(isset($response['error'])){
            $mensaje = "⚠️ " . $response['error'];
        }else{
            $mensaje = "❌ No se pudo registrar. Usuario o correo ya utilizados.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">

</head>
<body class="login">

    <div>
        <a href="login.php" class="btnVolver">Volver</a>

        <form method="post" class="formLogin">
            <h1>Registro</h1>

            <?php if (!empty($mensaje)): ?>
                <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

            <label>Usuario</label><br>
            <input type="text" name="usuario" required"><br><br>
        
            <label>Correo</label><br>
            <input type="email" name="correo" required"><br><br>
        
            <label>Contraseña</label><br>
            <input type="password" name="password" required"><br><br>

            <button class="btnGuardar" type="submit">Registarse</button>
        </form>
    </div>
</body>
</html>