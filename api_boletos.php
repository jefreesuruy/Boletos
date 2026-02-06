<?php
include("conexion.php");

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$method = $_SERVER['REQUEST_METHOD'];

function actualizarJSON($conexion)
{
    $sql = "SELECT * FROM boletos";
    $resultado = $conexion -> query($sql);
    $boletos = array();
    if($resultado->num_rows>0)
    {
        while($fila = $resultado->fetch_assoc())
        {
            $boletos[]=$fila;
        }
    }
        $json = json_encode($boletos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents("boletos.json",$json);
}

switch($method)
{
    case 'GET':
        if(isset($_GET['id']))
        {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM boletos where id=$id";
            $resultado=$conexion->query($sql);
            if($resultado -> num_rows>0)
            {
                echo json_encode($resultado->fetch_assoc(),JSON_UNESCAPED_UNICODE);
            }else{
                echo json_encode(["ERROR"=>"Boleto no encontrado"]);
            }
        }else{
            $sql = "SELECT * FROM boletos";
            $resultado=$conexion->query($sql);
            $boletos = array();
            while($fila = $resultado->fetch_assoc())
            {
                $boletos[]=$fila;
            }
            echo json_encode($boletos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;
    case 'POST':
        $data = json_decode(file_get_contents("php://input"),true);
        if(!isset($data['evento'],$data['descripcion'],$data['precio'],$data['imagen'],$data['estado']))
        {
            echo json_encode(["ERROR"=>"FALTAN CAMPOS REQUERIDOS"]);
        }
        $evento=$conexion->real_escape_string($data['evento']);
        $descripcion=$conexion->real_escape_string($data['descripcion']);
        $precio= intval($data['precio']);
        $imagen=$conexion->real_escape_string($data['imagen']);
        $estado=$conexion->real_escape_string($data['estado']);

        $sql = "INSERT INTO boletos (evento,descripcion,precio,imagen,estado) VALUES ('$evento','$descripcion','$precio','$imagen','$estado')";
        if($conexion->query($sql))
        {
            actualizarJSON($conexion);
            echo json_encode(["MENSAJE"=>"Agregado Correctamente"]);
        }else{
            echo json_encode(["ERROR"=>$conexion->error]);
        }
        break;
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"),true);
        $id = isset($data['id'])? intval($data['id']): (isset($get['id'])? intval($_GET['id']):0);
        if($id<=0)
        {
            echo json_encode(["ERROR"=>"ID REQUERIDO"]);
            break;
        }
        $evento=isset($data['evento'])? $conexion->real_escape_string($data['evento']): null;
        $descripcion=isset($data['descripcion'])? $conexion->real_escape_string($data['descripcion']): null;
        $precio=isset($data['precio'])? intval($data['precio']): null;
        $imagen=isset($data['imagen'])? $conexion->real_escape_string($data['imagen']): null;
        $estado=isset($data['estado'])? $conexion->real_escape_string($data['estado']): null;

        $actualizar=[];
        if($evento !==null){$actualizar[]="evento='$evento'";}
        if($descripcion !==null){$actualizar[]="descripcion='$descripcion'";}
        if($precio !==null){$actualizar[]="precio='$precio'";}
        if($imagen !==null){$actualizar[]="imagen='$imagen'";}
        if($estado !==null){$actualizar[]="estado='$estado'";}
        if(empty($actualizar))
        {
            echo json_encode(["ERROR"=>"NO SE ENVIARON CAMPOS"]);
            break;
        }

        $sql = "UPDATE boletos SET ".implode(", ",$actualizar)." WHERE id=$id";

        if($conexion->query($sql))
        {
            actualizarJSON($conexion);
            echo json_encode(["MENSAJE"=>"Actualizado Correctamente"]);
        }else{
            echo json_encode(["ERROR"=>$conexion->error]);
        }
        break;
    case 'DELETE':
        if(!isset($_GET['id']))
        {
            echo json_encode(["ERROR"=>"INGRESE ID"]);
            break;
        }
        $id=intval($_GET['id']);

        $sql="DELETE FROM boletos WHERE id=$id";

        if($conexion->query($sql))
        {
            actualizarJSON($conexion);
            echo json_encode(["MENSAJE"=>"Eliminado Correctamente"]);
        }else{
            echo json_encode(["ERROR"=>$conexion->error]);
        }
        break;
    default:
        echo json_encode(["ERROR"=>"Metodo no Permitido"]);
        break;
}
$conexion->close();

?>