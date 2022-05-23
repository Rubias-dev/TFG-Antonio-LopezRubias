<?php

namespace App\Models;

use CodeIgniter\Model;

class AdministracionModel extends Model{

    public function guardar($data){
        $db = \Config\Database::connect();
        $builder = $db->table('administracion');

        if($builder->insert($data) && $db->affectedRows() > 0){
            return $this->db->insertID();
        }else{
            return false;
        }
    }

    public function consultarUsuario($usuario){
        $query = $this->db->query("SELECT * FROM administracion WHERE (ad_usuario = '$usuario')");
        $row = $query->getRow();

        if(isset($row)){
            return $row;
        }else{
            return false;
        }
    }

}