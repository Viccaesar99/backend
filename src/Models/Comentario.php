<?php
namespace App\Models;

use App\Config\Model;
use PDO;
class Comentario extends Model {
    public function crearComentario($texto, $idUsuario, $idLugar){
        $stmt = $this->db->prepare("INSERT INTO comentarios (texto_comentario, id_usuario, id_lugar) VALUES (?,?,?)");
        $status = $stmt->execute([$texto, $idUsuario, $idLugar]);
        return $status ? $this->db->lastInsertId() : false;
    }

    public function borrarComentario($idComentario, $idUsuario){
        $stmt = $this->db->prepare("DELETE FROM comentarios WHERE id_comentario = ? AND id_usuario = ?");
        $stmt->execute([$idComentario, $idUsuario]);
        return $stmt->rowCount();
    }

    public function obtenerComentariosLugar($idLugar){
        $stmt = $this->db->prepare("SELECT comentarios.id_comentario, comentarios.texto_comentario, comentarios.fecha_comentario
        , usuarios.username_usuario, usuarios.foto_usuario FROM comentarios INNER JOIN usuarios 
        ON comentarios.id_usuario = usuarios.id_usuario
        WHERE id_lugar = ? ORDER BY comentarios.fecha_comentario DESC");
        $stmt->execute([$idLugar]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function editarComentario($texto, $idUsuario, $idComentario){
        $stmt = $this->db->prepare("UPDATE comentarios SET texto_comentario = ? WHERE id_comentario = ? AND id_usuario = ?");
        $stmt->execute([$texto, $idComentario, $idUsuario]);
        return $stmt->rowCount();
    }

}
?>