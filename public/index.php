<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}
require __DIR__ . "/../vendor/autoload.php";

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$proyectName = "/proyecto_foro/public";
$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace($proyectName, "", $url);
$r_method = $_SERVER['REQUEST_METHOD'];

$uriParts = explode("/",trim($uri, "/"));

$controllerName = $uriParts[0] ?? null;
$action = $uriParts[1] ?? null;
$parametros = array_slice($uriParts, 2);
 
if($controllerName && preg_match("#^[a-zA-Z]+$#", $controllerName)){
    $controllerName = "App\\Controllers\\" . ucfirst($uriParts[0]) . "Controller";
}else{
    http_response_code(404);
    echo json_encode(["status" => "not found", "message" => "controlador no econtrado"]);
    exit;
}

if (!class_exists($controllerName)){
    http_response_code(404);
    echo json_encode(["status" => "not found", "message" => "controlador no econtrado"]);
    exit;
}

$controller = new $controllerName;

if($action && preg_match("#^[a-zA-Z]+$#", $action)){
    $action = strtolower($action);
}else{
    http_response_code(404);
    echo json_encode(["status" => "not found", "message" => "accion no econtrada"]);
    exit;
}

if(!method_exists($controller, $action)){
    http_response_code(404);
    echo json_encode(["status" => "not found", "message" => "accion no encontrada"]);
    exit;
}

try {
    $controller->$action(...$parametros);
}catch(Exception $e){
    http_response_code($e->getCode() ?: 500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>