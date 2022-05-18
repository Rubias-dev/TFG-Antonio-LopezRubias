<?php

namespace App\Controllers;

use App\Models\GestionModel;

use App\Controllers\BaseController;

class Home extends Auth
{
    protected $model;
    protected $db;

    public function __construct(){
        $this->model = new GestionModel;
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";

        $this->smartyView('/templates/mainpage/body', $data);
    }

    public function insertar(){
       
            $data = [
                'puntuacion'    =>  $this->request->getPost('puntuacion'),
                'tiempo'        =>  $this->request->getPost('tiempo')
            ];
             $this->model->insert($data);
            //echo json_encode(["msg"=>"creado"]);
            return $this->respond(['data'=>'creado'],200);
    }

    public function getItems(){
        // Si trabajasemos sin filtros lo hariamos de esta manera que está comentada
        // $token = ($this->request->getHeader('Authorization')!=null)?$this->request->getHeader('Authorization')->getValue():'';
        // if($this->validateToken($token) == true){
            return $this->respond($this->model->findAll());
        // }else{
            // return  $this->respond(['message'=>'Token Invalido'],401);
        // }
    }
    
    public function getItemsEliminados(){
        return $this->respond( $this->model->onlyDeleted()->findAll());
    }

    public function eliminar(){
        $id =  $this->request->getPost('id');
        $this->model->delete($id);
        return $this->respond(['message'=>'Item eliminado con exito']);
    }

    public function editar(){
      
        $id =  $this->request->getPost('id');
        $data = [
            'puntuacion'    =>  $this->request->getPost('puntuacion'),
            'tiempo'        =>  $this->request->getPost('tiempo')
        ];
         $this->model->update($id, $data);
         return $this->respond(['message'=>'Item actualizado con exito']);
    }

    public function buscar(){
        $id =  $this->request->getPost('id');
        return $this->respond($this->model->find($id));
    }

    public function selectPuntuacion(){
      
        $builder = $this->db->table('gestion');
        $builder->select('puntuacion');
        $builder->where('deleted_at',NULL);
        $query = $builder->get();
        return $this->respond($query->getResult());
    }

}
