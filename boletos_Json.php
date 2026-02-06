<?php
echo "<a href='index.php' class='btnVolver'>Volver al Menu</a><br><br>";

include("conexion.php");

$sql="SELECT * FROM boletos";
$resultado = $conexion -> query($sql);
$boletos = array();

if($resultado->num_rows>0)
{
    while($fila = $resultado->fetch_assoc())
    {
        $boletos[]=$fila;
    }
}

$json = json_encode($boletos,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

file_put_contents("boletos.json",$json);
echo "Archivo boletos.json Creado Correactamente.";
$conexion->close();

?>