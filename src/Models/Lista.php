<?php
namespace App\Models;

use App\Config\Model;
use PDO;
class Lista extends Model {
    public function crearLista($data, $idUsuario){
        $stmt = $this->db->prepare("INSERT INTO listas(nombre_lista, id_usuario) VALUES (?,?)");
        $status = $stmt->execute([$data['nombre_lista'], $idUsuario]);
        return $status ? $this->db->lastInsertId() : false;
    }

    public function guardarLugar($idLista, $idLugar){
        $stmt = $this->db->prepare("INSERT INTO listas_lugares (id_lista, id_lugar) VALUES (?,?)");
        return $stmt->execute([$idLista, $idLugar]);
    }

    public function borrarLista($idLista, $idUsuario){
        $stmt = $this->db->prepare("DELETE FROM listas WHERE id_lista = ? AND id_usuario = ?");
        $stmt->execute([$idLista, $idUsuario]);
        return $stmt->rowCount();
    }

    public function obtenerListasUsuario($idUsuario){
        $stmt = $this->db->prepare("SELECT * FROM listas WHERE id_usuario = ?");
        $stmt->execute([$idUsuario]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerLugaresLista($idLista){
        $stmt = $this->db->prepare("SELECT * FROM lugares INNER JOIN listas_lugares 
        ON lugares.id_lugar = listas_lugares.id_lugar WHERE listas_lugares.id_lista = ?");
        $stmt->execute([$idLista]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function quitarLugarLista($idLugar, $idLista){
        $stmt = $this->db->prepare("DELETE FROM listas_lugares WHERE id_lugar = ? AND id_lista = ?");
        $stmt->execute([$idLugar, $idLista]);
        return $stmt->rowCount();
    }

    
}
?>