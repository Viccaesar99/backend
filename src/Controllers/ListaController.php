<?php
namespace App\Controllers;

use App\Config\Controller;
use App\Models\Lista;

class ListaController extends Controller {
    private $listaModel;

    public function __construct(){
        $this->listaModel = new Lista();
    }

    public function crear(){
        $this->metodHandler(['POST']);

        $input = json_decode(file_get_contents("php://input"), true);

        $nombreLista = $input['nombre_lista'] ?? null;

        if(!$input || empty($nombreLista)){
            http_response_code(400);
            echo json_encode(["status" => "missing", "message" => "no se recibieron datos validos"]);
            return;
        }

        $user = $this->validarToken();

        $status = $this->listaModel->crearLista($input, $user->sub);

        if($status){
            http_response_code(201);
            echo json_encode(["status" => "created", "message" => "lista agregada correctamente", "id" => $status]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "no se pudo crear el lugar"]);
        }

    }

    public function mostrar(){
        $this->metodHandler(['GET']);

        $user = $this->validarToken();

        $status = $this->listaModel->obtenerListasUsuario($user->sub);
        http_response_code(200);
        echo json_encode(["status" => "sucess", "data" => $status]);
        
    }

    public function borrar($idLista = null){
        $this->metodHandler(['DELETE']);
        if(!$idLista){
            http_response_code(400);
            echo json_encode(["status" => "missing", "message" => "no se recibio el id de la lista a borrar"]);
            return;
        }

        $user = $this->validarToken();

        $status = $this->listaModel->borrarLista($idLista, $user->sub);
        if($status){
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "lista borrada correctamente"]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "hubo un error al borrar la lista"]);
        }


    }

    public function agregar($idLista = null, $idLugar = null){
        $this->metodHandler(['POST']);
        if(!$idLista || !$idLugar){
            http_response_code(400);
            echo json_encode(["status" => "missing", "message" => "no se introdujeron datos validos"]);
            return;
        }

        $user = $this->validarToken();

        $status = $this->listaModel->guardarLugar($idLista, $idLugar);
        if($status){
            http_response_code(201);
            echo json_encode(["status" => "success", "message" => "lugar agregado a la lista correctamente"]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "hubo un error al agregar el lugar"]);
        }
    }

    public function listar($idLista = null){
        $this->metodHandler(['GET']);
        if(!$idLista){
            http_response_code(400);
            echo json_encode(["status" => "missing", "message" => "falta el id de la lista"]);
            return;
        }
        $user = $this->validarToken();

        $status = $this->listaModel->obtenerLugaresLista($idLista);
        if($status){
            http_response_code(200);
            echo json_encode(["status" => "success", "data" => $status]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "hubo un error al obtener los lugares"]);
        }

    }
 
    public function quitar($idLista = null, $idLugar = null){
        $this->metodHandler(['DELETE']);
        if(!$idLista || !$idLugar){
            http_response_code(400);
            echo json_encode(["status" => "missing", "message" => "no se introdujeron datos validos"]);
            return;
        }
        
        $user = $this->validarToken();

        $status = $this->listaModel->quitarLugarLista($idLugar, $idLista);
        if($status){
            http_response_code(200);
            echo json_encode(["status" => "success", "message" => "lugar quitado correctamente"]);
        }else{
            http_response_code(400);
            echo json_encode(["status" => "error", "message" => "hubo un error al borrar"]);
        }

    }
}
?>