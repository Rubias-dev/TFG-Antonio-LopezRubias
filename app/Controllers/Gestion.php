<?php

namespace App\Controllers;

use App\Models\GestionModel;

class Gestion extends Auth
{

    protected $model;
    protected $db;

    public function __construct(){
        $this->model = new GestionModel;
        $this->db = \Config\Database::connect();
    }


    public function insertarGestion(){
       
        $data = [
            'puntuacion'    =>  $this->request->getPost('puntuacion'),
            'tiempo'        =>  $this->request->getPost('tiempo')
        ];
         $this->model->insert($data);
        //echo json_encode(["msg"=>"creado"]);
        return $this->respond(['data'=>'creado'],200);
}



    public function getItemsGestion(){
        // Si trabajasemos sin filtros lo hariamos de esta manera que está comentada
        // $token = ($this->request->getHeader('Authorization')!=null)?$this->request->getHeader('Authorization')->getValue():'';
        // if($this->validateToken($token) == true){
            return $this->respond($this->model->findAll());
        // }else{
            // return  $this->respond(['message'=>'Token Invalido'],401);
        // }
    }
    
    public function getItemsEliminadosGestion(){
        return $this->respond( $this->model->onlyDeleted()->findAll());
    }

    public function eliminarGestion(){
        $id =  $this->request->getPost('id');
        $this->model->delete($id);
        return $this->respond(['message'=>'Item eliminado con exito']);
    }

    public function editarGestion(){
      
        $id =  $this->request->getPost('id');
        $data = [
            'puntuacion'    =>  $this->request->getPost('puntuacion'),
            'tiempo'        =>  $this->request->getPost('tiempo')
        ];
         $this->model->update($id, $data);
         return $this->respond(['message'=>'Item actualizado con exito']);
    }

    public function buscarGestion(){
        $id =  $this->request->getPost('id');
        return $this->respond($this->model->find($id));
    }

    public function selectPuntuacionGestion(){
      
        $builder = $this->db->table('gestion');
        $builder->select('puntuacion');
        $builder->where('deleted_at',NULL);
        $query = $builder->get();
        return $this->respond($query->getResult());
    }


}