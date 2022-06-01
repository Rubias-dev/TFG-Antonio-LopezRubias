<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuariosModel extends Model{

    public function guardar($data){
        $db = \Config\Database::connect();
        $builder = $db->table('usuarios');

        if($builder->insert($data) && $db->affectedRows() > 0){
            return $this->db->insertID();
        }else{
            return false;
        }
    }

    public function eliminar($data){
        $db = \Config\Database::connect();
        $builder = $db->table('usuarios');

        if($builder->delete($data) && $db->affectedRows() > 0){
            return true;
        }else{
            return false;
        }
    }

    public function eliminarHistorial($data){
        $db = \Config\Database::connect();
        $builder = $db->table('administracion');

        if($builder->delete($data) && $db->affectedRows() > 0){
            return true;
        }else{
            return false;
        }
    }

    public function consultarUsuario($usuario){
        $query = $this->db->query("SELECT * FROM usuarios WHERE (usu_usuario = '$usuario')");
        $row = $query->getRow();

        if(isset($row)){
            return $row;
        }else{
            return false;
        }
    }

    public function consultarHistorialUsuario($usuario){
        $query = $this->db->query("SELECT * FROM administracion WHERE (ad_usuario = '$usuario')");
        $row = $query->getResultArray();

        if(isset($row)){
            return $row;
        }else{
            return false;
        }
    }

    public function consultarCredenciales($usuario, $password){
        $query = $this->db->query("SELECT * FROM usuarios WHERE (usu_usuario = '$usuario') AND (usu_password = '$password')");
        $row = $query->getRow();

        if(isset($row)){
            return $row;
        }else{
            return false;
        }
    }

}