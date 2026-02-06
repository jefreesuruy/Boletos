<?php
echo "<a href='index.php' class='btnVolver'>Volver al Menu</a><br><br>";

include("conexion.php");

$sql="SELECT * FROM usuarios";
$resultado = $conexion -> query($sql);
$usuarios = array();

if($resultado->num_rows>0)
{
    while($fila = $resultado->fetch_assoc())
    {
        $usuarios[]=$fila;
    }
}

$json = json_encode($usuarios,JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

file_put_contents("usuarios.json",$json);
echo "Archivo usuarios.json Creado Correactamente.";
$conexion->close();

?>