<?php
namespace App\Models;

use App\Config\Model;
use PDO;
class Publicacion extends Model {
    public function crearPublicacion($idUsuario, $data){
        $stmt = $this->db->prepare("INSERT INTO publicaciones
        (nombre_publicacion,
        descripcion_publicacion,
        id_usuario) VALUES (?,?,?)");
        $status = $stmt->execute([$data['nombre_publicacion'],
        $data['descripcion_publicacion'], $idUsuario]);
        return $status ? $this->db->lastInsertId() : false;
    }

    public function publicacionPorUsuario($idUsuario){
        $stmt = $this->db->prepare("SELECT nombre_publicacion,
        descripcion_publicacion,
        fecha_publicacion FROM publicaciones WHERE id_usuario = ?");
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPublicaciones(){
        $stmt = $this->db->query("SELECT * FROM publicaciones");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function borrarPublicacion($idPublicacion, $idUsuario){
        $stmt = $this->db->prepare("DELETE FROM publicaciones
         WHERE id_publicacion = ? AND id_usuario = ?");
        $stmt->execute([$idPublicacion, $idUsuario]);
        return $stmt->rowCount();
    }

}
?>