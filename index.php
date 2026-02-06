<?php
session_start();

if(!isset($_SESSION['rol']))
{
    header("Location: login.php");
    exit;
}

$apiUrl = "http://localhost/EjemplosPHP/OCTUBRE/29-10-2025%20BD%20BOLETOS/api_boletos.php";
$response = @file_get_contents($apiUrl);
$boletos = json_decode($response, true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Boletos</title>
    <link rel="stylesheet" href="styles.css?v=<?php echo time(); ?>">

</head>
<body class="index">
    
    <p>Bienvenido <strong><?= htmlspecialchars($_SESSION['nombre']);?></strong>(<?= htmlspecialchars($_SESSION['rol'])?>)</p>
    <a href="logout.php" class="btnVolver">Cerrar Sesión</a><br><br>
    
    <h1>Eventos</h1>

    <div class="container">
            
        <?php if($_SESSION['rol']==='admin' || $_SESSION['rol']==='user'):?>
            <a href="form_boletos.php" class="btnAgregar">+ Agregar Boleto</a>
        <?php endif;?>

        <div class="grid">
            <?php if(!empty($boletos) && is_array($boletos)):?>
                <?php foreach($boletos as $boleto):?>
                    <div class="card">
                        <img class="imgEvento" src="<?= htmlspecialchars($boleto['imagen']);?>" alt="">
                        <h3>
                            <?= htmlspecialchars($boleto['evento']);?>
                        </h3>
                        <p>
                            <?= htmlspecialchars($boleto['descripcion']);?>
                        </p>
                        <p>
                            <strong>Precio: </strong>Q. <?= htmlspecialchars($boleto['precio']);?>.00
                        </p>
                        <div class="btnCard">
                            <?php if($_SESSION['rol']=== 'admin'):?>
                                <a href="form_boletos.php?id=<?= $boleto['id'];?>">✏️</a>
                                <a href="form_boletos.php?delete=<?= $boleto['id'];?>" onclick="return confirm('Eliminar?');">🗑️</a>
                            <?php endif;?>
                        </div>
                    </div>
                <?php endforeach;?>
            <?php else:?>
                <p>No hay Registros.</p>
            <?php endif;?>
        </div>
    </div>
</body>
</html>