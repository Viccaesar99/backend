<?php
namespace App\Controllers;

use App\Config\Controller;
use App\Models\Publicacion;

class PublicacionController extends Controller {
    private $publicacionModel;

    public function __construct()
    {
        $this->publicacionModel = new Publicacion(); 
    }

    public function index(){
        $this->metodHandler(['GET']);
        $data = $this->publicacionModel->obtenerPublicaciones();
        http_response_code(200);
        echo json_encode(["status" => 200, "data" => $data]);
    }

    public function crear(){
        $this->metodHandler(['POST']);
        $input = json_decode(file_get_contents("php://input"), true);

        $nombre = $input['nombre_publicacion'] ?? null;
        $descripcion = $input['descripcion_publicacion'] ?? null;

        if(!$input || empty($nombre) || empty($descripcion)){
            http_response_code(400);
            echo json_encode(["status" => 400, "message" => "datos invalidos"]);
            return;
        }

        $user = $this->validarToken();

        $status = $this->publicacionModel->crearPublicacion($user->sub, $input);
        if($status){
            http_response_code(201);
            echo json_encode(["status" => 201, "message" => "publicacion creada correctamente"]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => 400, "message" => "hubo un error al crear la publicacion"]);
        }
    }

    public function borrar($idPublicacion = null){
        $this->metodHandler(['DELETE']);
        if(!$idPublicacion){
            http_response_code(400);
            echo json_encode(["status" => 400, "message" => "datos invalidos"]);
            return;
        }

        $user = $this->validarToken();

        $status = $this->publicacionModel->borrarPublicacion($idPublicacion, $user->sub);
        if($status){
            http_response_code(201);
            echo json_encode(["status" => 201, "message" => "publicacion borrada correctamente"]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => 400, "message" => "hubo un error al borrar la publicacion"]);
        }
    }
}
?>