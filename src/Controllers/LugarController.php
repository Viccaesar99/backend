<?php 
namespace App\Controllers;

use App\Config\Controller;
use App\Models\Lugares;

class LugarController extends Controller{
    private $lugarModel;

    public function __construct()
    {
        $this->lugarModel = new Lugares();
    }

    public function index(){
        $this->metodHandler(['GET']);
        $data = $this->lugarModel->getAll();
        http_response_code(200);
        echo json_encode(["status" => "success", "data" => $data]);
    }

    public function mostrar($id = null){
        $this->metodHandler(['GET']);
        if(!$id){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se recibieron datos validos"]);
            return;
        }

        $data = $this->lugarModel->getById($id);
        if($data){
            http_response_code(200);
            echo json_encode(["status" => "success", "data" => $data]);
        }else {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "no se encotro el lugar"]);
        }


    }

    public function crear(){
        $this->metodHandler(['POST']);
        $input = json_decode(file_get_contents("php://input"), true);

        if(!$input){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se recibieron datos validos"]);
            return;
        }

        $status = $this->lugarModel->crearLugar($input);
        if($status){
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "lugar agregado correctamente"]);
        }else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "error al crear el lugar"]);
        }

    }

    public function borrar($id = null){
        $this->metodHandler(['DELETE']);
        if(!$id){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "datos invalidos"]);
            return;
        }

        $status = $this->lugarModel->deleteLugar($id);
        if ($status){
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "lugar eliminado correctamente"]);
        }else{
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "no se encontro el lugar"]);
        }
    }

    public function actualizar($id = null){
        $this->metodHandler(['PUT']);
        $input = json_decode(file_get_contents("php://input"), true);

        if(!$id || !$input){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "datos invalidos"]);
            return;
        }

        $status = $this->lugarModel->updateLugar($id, $input);
        if($status){
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "lugar actualizado correctamente"]);
        }else {
            http_response_code(404);
            echo json_encode(["status" => "error", "message" => "lugar no encontrado"]);
        }
    }
}

?>