<?php
namespace App\Models;

use App\Config\Model;
use PDO;

class User extends Model {
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT id_usuario, username_usuario, nombre_usuario, 
        correo_usuario, descripcion_usuario, foto_usuario, fecha_registro FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUserName($userName) {
        $stmt = $this->db->prepare("SELECT id_usuario, username_usuario, nombre_usuario, 
        correo_usuario, descripcion_usuario, foto_usuario, fecha_registro FROM usuarios WHERE username_usuario = ?");
        $stmt->execute([$userName]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByEmail($emailUsuario) {
        $stmt = $this->db->prepare("SELECT id_usuario, username_usuario, nombre_usuario, 
        correo_usuario, clave_usuario, descripcion_usuario, foto_usuario, fecha_registro FROM usuarios WHERE correo_usuario = ?");
        $stmt->execute([$emailUsuario]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createUser($data) {
        if ($this->getByEmail($data['correo_usuario']) || $this->getByUserName($data['username_usuario'])){
            return false;
        }
        
        $claveUsuario = password_hash($data['clave_usuario'], PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO usuarios 
        (username_usuario, nombre_usuario, correo_usuario, clave_usuario)
        VALUES (?,?,?,?)");
        $status = $stmt->execute([$data['username_usuario'], $data['nombre_usuario'], $data['correo_usuario'], $claveUsuario]);
        return $status ? $this->db->lastInsertId() : false ;
        
    }

    public function updateDescripcion($id, $data) {
        if (!$this->getById($id)){
            return false;
        }
        $user = $this->getByUserName($data['username_usuario']);
        if ($user && $user['id_usuario'] != $id){
            return false;
        }

        $stmt = $this->db->prepare("UPDATE usuarios SET descripcion_usuario = ? WHERE id_usuario = ?");
        $stmt->execute([$data['descripcion_usuario'], $id]);
        return $stmt->rowCount();
    }

    public function updateFoto($id, $data) {
        if (!$this->getById($id)){
            return false;
        }
        $user = $this->getByUserName($data['username_usuario']);
        if ($user && $user['id_usuario'] != $id){
            return false;
        }

        $stmt = $this->db->prepare("UPDATE usuarios SET foto_usuario = ? WHERE id_usuario = ?");
        $stmt->execute([$data['foto_usuario'], $id]);
        return $stmt->rowCount();
    }

    public function loginUser($data){
        $user = $this->getByEmail($data['correo_usuario']);
        if ($user && password_verify($data['clave_usuario'], $user['clave_usuario'])){
            unset($user['clave_usuario']);
            return $user;
        }else{
            return false;
        }
    }
}
?>