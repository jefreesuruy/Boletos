<?php
include("conexion.php");

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$method = $_SERVER['REQUEST_METHOD'];

function actualizarJSON($conexion)
{
    $sql = "SELECT * FROM usuarios";
    $resultado = $conexion -> query($sql);
    $usuarios = [];

    if($resultado->num_rows>0)
    {
        while($fila = $resultado->fetch_assoc())
        {
            $usuarios[]=$fila;
        }
    }
        $json = json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        file_put_contents("usuarios.json", $json);
}

switch($method)
{
    case 'GET':
        if(isset($_GET['id']))
        {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM usuarios where id=$id";
            $resultado=$conexion->query($sql);
            if($resultado -> num_rows>0)
            {
                echo json_encode($resultado->fetch_assoc(),JSON_UNESCAPED_UNICODE);
            }else{
                echo json_encode(["ERROR"=>"Usuario no encontrado"]);
            }
        }else{
            $sql = "SELECT * FROM usuarios";
            $resultado=$conexion->query($sql);
            $usuarios = [];
            while($fila = $resultado->fetch_assoc())
            {
                $usuarios[]=$fila;
            }
            echo json_encode($usuarios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }
        break;
    case 'POST':
        $data = json_decode(file_get_contents("php://input"),true);

        if(!isset($data['usuario'],$data['correo'],$data['password']))
        {
            echo json_encode(["ERROR"=>"FALTAN CAMPOS REQUERIDOS"]);
        }

        $usuario=$conexion->real_escape_string($data['usuario']);
        $correo=$conexion->real_escape_string($data['correo']);
        $password=$conexion->real_escape_string($data['password']);
        $rol = isset($data['rol']) ? $conexion->real_escape_string($data['rol']) : 'visitante';

        try{
            $sql = "INSERT INTO usuarios (usuario,correo,password,rol) VALUES ('$usuario','$correo','$password','$rol')";
            if($conexion->query($sql))
            {
                actualizarJSON($conexion);
                echo json_encode(["success" => true,"MENSAJE" => "Agregado Correctamente"]);
            }else{
                echo json_encode(["ERROR"=> "ERROR AL INGRESAR USUARIO"]);
            }
        }catch (mysqli_sql_exception $e){
            if($e->getCode() == 1062) // para duplicado
            {
                echo json_encode(["ERROR" => "El usuario o correo ya existe."]);
            }else{
                echo json_encode(["ERROR"=>"ERROR EN LA BASE DE DATOS ". $e->getMessage()]);
            }
        }
        break;
    default:
        echo json_encode(["ERROR"=>"Metodo no Permitido"]);
        break;
}

$conexion->close();

?>