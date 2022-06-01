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
        $row = $query->getResultArray();

        if(isset($row)){
            return $row;
        }else{
            return false;
        }
    }


    public function getItemsLoggedAdmin(){
        $query = $this->db->query("SELECT * FROM administracion WHERE (ad_usuario != 'no logueado')");
        $result = $query->getResultArray();

        if(isset($result)){
            return $result;
        }else{
            return false;
        }
    }

    public function getAllItemsAdmin(){
        $query = $this->db->query("SELECT * FROM administracion");
        $result = $query->getResultArray();

        if(isset($result)){
            return $result;
        }else{
            return false;
        }
    }

    public function getAllItemsUsuariosAdmin(){
        $query = $this->db->query("SELECT * FROM usuarios");
        $result = $query->getResultArray();

        if(isset($result)){
            return $result;
        }else{
            return false;
        }
    }

    public function getItemsUnloggedAdmin(){
        $query = $this->db->query("SELECT * FROM administracion WHERE (ad_usuario = 'no logueado')");
        $result = $query->getResultArray();

        if(isset($result)){
            return $result;
        }else{
            return false;
        }
    }

    public function getItemsAdmin($columna){
        $query = $this->db->query("SELECT $columna FROM administracion");
        $result = $query->getResultArray();

        if(isset($result)){
            return $result;
        }else{
            return false;
        }
    }

    public function getItemsUsuariosAdmin($columna){
        $query = $this->db->query("SELECT $columna FROM usuarios");
        $result = $query->getResultArray();

        if(isset($result)){
            return $result;
        }else{
            return false;
        }
    }

    public function getUsuarioById($id){
        $query = $this->db->query("SELECT * FROM usuarios WHERE (usu_id = '$id')");
        $result = $query->getRow();

        if(isset($result)){
            return $result;
        }else{
            return false;
        }
    }

    public function activeUsuario($id,$data){
        $this->update($id,$data);
        return $this->respond(['message'=>'Usuario cambio de estado con exito']);
    }

    public function eliminarAdmin(){
        $id =  $this->request->getPost('ad_id');
        $this->delete($id);
        return $this->respond(['message'=>'Item eliminado con exito']);
    }

    

    public function editarAdmin(){
      
        $id =  $this->request->getPost('ad_id');
        $data = [
            'ad_usuario'    =>  $this->request->getPost('puntuacion'),
            'ad_juego'        =>  $this->request->getPost('juego'),
            'ad_dificultad'        =>  $this->request->getPost('dificultad'),
            'ad_aciertos'        =>  $this->request->getPost('aciertos'),
            'ad_fallos'        =>  $this->request->getPost('fallos'),
            'ad_puntuacion'        =>  $this->request->getPost('puntuacion'),
            'ad_fecha'        =>  $this->request->getPost('fecha'),
        ];
         $this->update($id, $data);
         return $this->respond(['message'=>'Item actualizado con exito']);
    }

    public function buscarAdmin(){
        $id =  $this->request->getPost('ad_id');
        return $this->respond($this->find($id));
    }


}