<?php
namespace App\Controllers;

use App\Config\Controller;
use App\Models\User;

class UserController extends Controller{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function crear(){
        $this->metodHandler(['POST']);

        $input = json_decode(file_get_contents("php://input"), true);

        if(!$input){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "datos invalidos"]);
            return;
        }

        $status = $this->userModel->createUser($input);
        if($status){
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "usuario creado correctamente", "id" => $status]);
        }else{
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "no se pudo crear el usuario"]);
        }
    }

    


}
?>