<?php

namespace App\Controllers;

use App\Models\UsuariosModel;

class Usuarios extends Auth
{

    protected $model;
    protected $db;

    public function __construct(){
        $this->model = new UsuariosModel;
        $this->db = \Config\Database::connect();
    }


    public function insertarUsuarios(){
       
        $data = [
            'usuario'   =>  $this->request->getPost('usuario'),
            'password'  =>  $this->request->getPost('password'),
            'type'      =>  $this->request->getPost('type')
        ];
         $this->model->insert($data);
        //echo json_encode(["msg"=>"creado"]);
        return $this->respond(['data'=>'creado'],200);
}



    public function getItemsUsuarios(){
        // Si trabajasemos sin filtros lo hariamos de esta manera que está comentada
        // $token = ($this->request->getHeader('Authorization')!=null)?$this->request->getHeader('Authorization')->getValue():'';
        // if($this->validateToken($token) == true){
            return $this->respond($this->model->findAll());
        // }else{
            // return  $this->respond(['message'=>'Token Invalido'],401);
        // }
    }
    
    public function getItemsEliminadosUsuarios(){
        return $this->respond( $this->model->onlyDeleted()->findAll());
    }

    public function eliminarUsuarios(){
        $id =  $this->request->getPost('id');
        $this->model->delete($id);
        return $this->respond(['message'=>'Item eliminado con exito']);
    }

    public function editarUsuarios(){
      
        $id =  $this->request->getPost('id');
        $data = [
            'usuario'   =>  $this->request->getPost('usuario'),
            'password'  =>  $this->request->getPost('password'),
            'type'      =>  $this->request->getPost('type')
        ];
         $this->model->update($id, $data);
         return $this->respond(['message'=>'Item actualizado con exito']);
    }

    public function buscarUsuarios(){
        $id =  $this->request->getPost('id');
        return $this->respond($this->model->find($id));
    }

    public function selectUsuarioUsuarios(){
      
        $builder = $this->db->table('usuarios');
        $builder->select('usuario');
        $builder->where('deleted_at',NULL);
        $query = $builder->get();
        return $this->respond($query->getResult());
    }


    public function obtenerUsuario($data){
        $query = $this->db->table('usuarios');
        $query->where($data);
        print_r($query->get()->getResultArray());
        return $query->get()->getResultArray();
    }

    public function login(){

        $usuario = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');
        $type = $this->request->getPost('type');

        $data = [
            'usuario'   =>  $usuario,
            'password'  =>  $password,
            'type'      =>  $type
        ];

        $query = $this->db->table('usuarios');
        $query->where($data);
        $datosUsuario = $query->get()->getResultArray();


        if(count($datosUsuario) > 0 && password_verify($password, $datosUsuario[0]['password'])){
            //creamos sesion de usuario si hay usuario y la contraseña es correcta
            $data = [
                'usuario' => $datosUsuario[0]['usuario'],
                'type' => $datosUsuario[0]['type']
            ];
            $session = session();
            $session->set($data);
            
            return redirect()->to(base_url('/home'))->with('mensaje','1');
        }else{
            return redirect()->to(base_url('/'))->with('mensaje','0');
        }

    }

}