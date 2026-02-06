<?php
session_start();
if(!isset($_SESSION['rol']))
{
    header("Location: login.php");
    exit;
}
if($_SESSION['rol']!=='admin' && $_SESSION['rol']!=='user')
{
    die("Acceso denegado. Solo Administradores pueden ingresar Aqui.");
}
?>

<?php

$apiUrl = "http://localhost/EjemplosPHP/OCTUBRE/29-10-2025%20BD%20BOLETOS/api_boletos.php";

// CREAR O EDITAR
if($_SERVER['REQUEST_METHOD']=== 'POST')
{
    $data = [
        "evento" => $_POST['evento'],
        "descripcion" => $_POST['descripcion'],
        "precio" => $_POST['precio'],
        "imagen" => $_POST['imagen'],
        "estado" => $_POST['estado']
    ];

    $id = isset($_POST['id']) ? (int)$_POST['id']: 0;

    $options = [
        'http' => [
            'header' => "Content-Type: application/json \r\n",
            'method' => $id > 0 ? 'PUT' : 'POST', // CREAR O EDITAR
            'content' => json_encode($id > 0 ? array_merge($data, ['id' => $id]): $data),
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($apiUrl . ($id > 0 ? "?id=$id" : ""), false, $context);

    header("Location: index.php");
    exit;
}

// ELIMINAR
if(isset($_GET['delete']))
{
    $id = intval($_GET['delete']);
    $options = [
        'http' => [
            'method' => 'DELETE'
        ]
    ];
    $context = stream_context_create($options);
    file_get_contents("$apiUrl?id=$id", false, $context);

    header("Location: index.php");
    exit;
}

// MOSTRAR
$boleto = null;
if(isset($_GET['id']))
{
    $id = intval($_GET['id']);
    $response = file_get_contents("$apiUrl?id=$id");
    $boleto = json_decode($response, true);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">

    <title><?= $boleto ? "Editar Boleto" : "Agregar Boleto";?></title>
</head>
<body class="formBoletos">
    <h2><?= $boleto ? "Editar Boleto" : "Agregar Boleto";?></h2>
    
    <a href="index.php" class="btnVolver">Volver</a>

    <div class="formulario">
        <form method="post" class="formularioBoletos">
            <?php if($boleto):?>
                <input type="hidden" name="id" value="<?= $boleto['id'];?>">
            <?php endif;?>

            <label>Evento: </label><br>
            <input type="text" name="evento" required value="<?= $boleto['evento'] ?? '';?>"><br>

            <label>Descripción: </label><br>
            <input type="text" name="descripcion" required value="<?= $boleto['descripcion'] ?? '';?>"><br>

            <label>Precio: </label><br>
            <input type="number" name="precio" required value="<?= $boleto['precio'] ?? '';?>"><br>

            <label>Imagen: </label><br>
            <input type="text" name="imagen" required value="<?= $boleto['imagen'] ?? '';?>"><br>

            <label>Estado: </label><br>
            <input type="text" name="estado" required value="<?= $boleto['estado'] ?? '';?>"><br>

            <button class="btnGuardar" type="submit"><?= $boleto? "Actualizar":"Agregar";?></button>

        </form>
    </div>
</body>
</html>