<?php
namespace App\Config;

use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Controller {
    public function metodHandler($allowedMethods){
        $method = $_SERVER['REQUEST_METHOD'];
        if(!in_array($method, $allowedMethods)){
            http_response_code(405);
            echo json_encode(["status" => "unautorized", 
            "message" => "metodo $method no permitido, utiliza " . implode(", ", $allowedMethods)]);
            exit;
        }
    }

    public function validarToken(){
        $key = $_ENV['JWT_KEY'];

        $headers = getallheaders();
        if(!isset($headers['Authorization'])){
            http_response_code(401);
            echo json_encode(["status" => 401, "message" => "token requerido para autenticar"]);
            exit;
        }

        $token = str_replace("Bearer ", "", $headers['Authorization']);
        try {
            $decoded = JWT::decode($token, new Key($key, 'HS256'));
            return $decoded;
        }catch(Exception $e){
            http_response_code(401);
            echo json_encode(["status" => 401, "message" => "token invalido"]);
            exit;
        }
    }
}
?>