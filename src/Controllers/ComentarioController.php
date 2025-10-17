<?php
namespace App\Controllers;

use App\Config\Controller;
use App\Models\Comentario;

class ComentarioController extends Controller{
    private $comentarioModel;

    public function __construct()
    {
        $this->comentarioModel = new Comentario();
    }

    public function mostrar($id = null){
        $this->metodHandler(['GET']);
        if(!$id){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se recibieron datos validos"]);
            return;
        }

        $status = $this->comentarioModel->obtenerComentariosLugar($id);
        if($status){
            http_response_code(200);
            echo json_encode(["status" => "success", "data" => $status]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se encontraron comentarios"]);
        }
    }

    public function crear($idLugar = null){
        $this->metodHandler(['POST']);
        $input = json_decode(file_get_contents("php://input"), true);

        if(!$input || empty($input['texto_comentario']) || !$idLugar){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se recibieron datos validos"]);
            return;
        }

        $user = $this->validarToken();

        $status = $this->comentarioModel->crearComentario($input['texto_comentario'], $user->sub, $idLugar);
        if($status){
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "comentario agregado correctamente", "id" => $status]);
        }else{
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "hubo un error al agregar el comentario"]);
        }

    }

    public function actualizar($idComentario = null){
        $this->metodHandler(['PATCH']);
        $input = json_decode(file_get_contents("php://input"), true);

        if(!$input || empty($input['texto_comentario']) || !$idComentario){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se recibieron datos validos"]);
            return;
        }

        $user = $this->validarToken();

        $status = $this->comentarioModel->editarComentario($input['texto_comentario'], $user->sub, $idComentario);
        if($status){
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "comentario editado correctamente", "id" => $status]);
        }else{
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "hubo un error al editar el comentario"]);
        }

    }

    public function borrar($id = null){
        $this->metodHandler(['DELETE']);
        if(!$id){
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se recibieron datos validos"]);
            return;
        }

        $user = $this->validarToken();

        $status = $this->comentarioModel->borrarComentario($id, $user->sub);
        if($status){
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "comentario borrado correctamente"]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se pudo borrar el comentario"]);
        }
    }
}
?>