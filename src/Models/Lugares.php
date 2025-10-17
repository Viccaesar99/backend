<?php
namespace App\Models;

use App\Config\Model;
use PDO;
class Lugares extends Model {
    public function getAll(){
        $stmt = $this->db->query("SELECT * FROM lugares");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM lugares WHERE id_lugar = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crearLugar($data){
        $stmt = $this->db->prepare("INSERT INTO lugares(nombre_lugar, descripcion_lugar, ubicacion_lugar) VALUES
        (?,?,?)");
        $status = $stmt->execute([$data['nombre_lugar'], $data['descripcion_lugar'],$data['ubicacion_lugar']]);
        return $status ? $this->db->lastInsertId() : false;
    }

    public function updateLugar($id, $data){
        $stmt = $this->db->prepare("UPDATE lugares SET nombre_lugar = ?, descripcion_lugar = ?, ubicacion_lugar = ? WHERE id_lugar = ?");
        $stmt->execute([$data['nombre_lugar'], $data['descripcion_lugar'], $data['ubicacion_lugar'], $id]);
        return $stmt->rowCount();
    }

    public function deleteLugar($id){
        $stmt = $this->db->prepare("DELETE FROM lugares WHERE id_lugar = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount();
    }
}

?>