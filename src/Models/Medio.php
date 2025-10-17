<?php
namespace App\Models;

use App\Config\Model;
use PDO;
class Medio extends Model {
    public function crearMedio($data, $idPublicacion){
        $stmt = $this->db->prepare("INSERT INTO medios_publicaciones(url_medio, id_publicacion) VALUES (?,?)");
        $status = $stmt->execute([$data['url_medio'], $idPublicacion]);
        return $status ? $this->db->lastInsertId() : false;
    }

    public function obtenerMediosPublicacion($idPublicacion){
        $stmt = $this->db->prepare("SELECT * FROM medios_publicaciones WHERE id_publicacion = ?");
        $stmt->execute([$idPublicacion]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


}
?>