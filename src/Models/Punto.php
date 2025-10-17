<?php
namespace App\Models;

use App\Config\Model;
use PDO;

class Punto extends Model {
    public function crearPunto($data, $idLugar){
        $stmt = $this->db->prepare("INSERT INTO puntos_cercanos (nombre_punto, descripcion_punto, id_lugar) 
        VALUES (?,?,?)");
        $status = $stmt->execute([$data['nombre_punto'], $data['descripcion_punto'], $idLugar]);
        return $status ? $this->db->lastInsertId() : false;
    }

    public function obtenerPuntosLugar($idLugar){
        $stmt = $this->db->prepare("SELECT * FROM puntos_cercanos WHERE id_lugar = ?");
        $stmt->execute([$idLugar]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function editarPunto($idPunto, $data){
        $stmt = $this->db->prepare("UPDATE puntos_cercanos SET nombre_punto = ?, descripcion_punto = ? 
        WHERE id_punto = ?");
        $stmt->execute([$data['nombre_punto'], $data['descripcion_punto'], $idPunto]);
        return $stmt->rowCount();
    }

    public function borrarPunto($idPunto){
        $stmt = $this->db->prepare("DELETE FROM puntos_cercanos WHERE id_punto = ?");
        $stmt->execute([$idPunto]);
        return $stmt->rowCount();
    }
}
?>