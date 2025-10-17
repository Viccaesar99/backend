<?php
namespace App\Controllers;

use App\Config\Controller;
use App\Models\User;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;


class AuthController extends Controller{
    private $userModel;
    
    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login(){
        $this->metodHandler(['POST']);
        $input = json_decode(file_get_contents("php://input"), true);

        if(!$input){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "datos invalidos"]);
            return;
        }

        $correo = $input['correo_usuario'] ?? null;
        $clave = $input['clave_usuario'] ?? null;

        if(empty($correo) || empty($clave)){
            http_response_code(400);
            echo json_encode(["status" => "missing", "message" => "hay datos faltantes"]);
            return;
        }

        $user = $this->userModel->loginUser($input);
        if($user){
            $key = $_ENV['JWT_KEY'];
            $payload = [
                "sub" => $user['id_usuario'],
                "iat" => time(),
                "exp" => time() + 3600
            ];
            $jwt = JWT::encode($payload, $key, 'HS256');
            http_response_code(200);
            echo json_encode(["status" => 200, "token" => $jwt, "message" => "sesion iniciada correctamente"]);
        }else{
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "correo o contraseña invalidos"]);
        }

    }

    public function logout(){
        $this->metodHandler(['POST']);
        session_unset();
        session_destroy();
        http_response_code(200);
        echo json_encode(["status" => "success", "message" => "sesion cerrada correctamente"]);
    }
}
?>