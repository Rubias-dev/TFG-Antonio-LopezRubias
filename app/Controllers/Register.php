<?php

namespace App\Controllers;

use App\Models\UsuariosModel;

class Register extends BaseController{

    public $encrypter;

    public function __construct()
    {
        helper('url');
        $this->encrypter = \Config\Services::encrypter();
    }

    public function index(){

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";

        $this->smartyView('/templates/register/body', $data);
    }

    public function guardar(){

        $res = array();

        $usuarioLogin = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');
        $password2 = $this->request->getPost('password2');

        $Usuario = new UsuariosModel();

        $userInfo = $Usuario->consultarUsuario($usuarioLogin);
        
        if($userInfo){
            $res['respuesta'] = 'no';
            $res['msg'] = 'El usuario ya se encuentra registrado.';
            echo json_encode($res);
            exit();
        }

        $data = [
            'usu_usuario' => $usuarioLogin,
            'usu_password' => $password
        ];
       
        $usuario = $Usuario->guardar($data);

        if($usuario){
            $res['respuesta'] = 'si';
            $res['msg'] = 'El usuario se ha registrado correctamente.';
        }else{
            $res['respuesta'] = 'no';
            $res['msg'] = 'No se ha podido registrar el usuario';
        }

        echo json_encode($res);
        exit();
    }
}
