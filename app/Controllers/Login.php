<?php

namespace App\Controllers;

use App\Models\UsuariosModel;

class Login extends BaseController{

    public $encrypter;

    public function __construct()
    {
        helper('url');
        $this->encrypter = \Config\Services::encrypter();
        $session = \Config\Services::session();
    }

    public function index(){

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";

        $this->smartyView('/templates/login/body', $data);
    }

    function signin(){

        $res = array();

        $usuarioLogin = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');
       
        $Usuario = new UsuariosModel();
        $userInfo = $Usuario->consultarCredenciales($usuarioLogin, $password);


        if($userInfo){
            $userInfoArr = (array) json_decode(json_encode($userInfo, true));
        
            $data = [
                "usuario" => $userInfoArr['usu_usuario'],
                "type" => $userInfoArr['usu_type'],
                "active" => $userInfoArr['usu_active'],
            ];

            $session = session();
            $session->set($data);

            $res['respuesta'] = 'si';
            $res['msg'] = 'Credenciales correctas.';
            echo json_encode($res);

        }else{
            $res['respuesta'] = 'no';
            $res['msg'] = 'Credenciales incorrectas.';
            echo json_encode($res);
            exit();
        }

/*         if($usuario){
            $res['respuesta'] = 'si';
        }else{
            $res['respuesta'] = 'no';
        }

        echo json_encode($res); */
        exit();
    }

    public function signout(){
        $session = session();
        $session->destroy();
        return redirect()->to(base_url());
    }
}
