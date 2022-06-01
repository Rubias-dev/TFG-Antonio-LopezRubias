<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Register extends BaseController{

    public $encrypter;

    public function __construct()
    {
        helper('url');
        $this->encrypter = \Config\Services::encrypter();
    }

    public function index(){

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";

        if(isset($_SESSION['type'])){
            if($_SESSION['type'] == 'admin'){
                $this->smartyView('/templates/register/body', $data);
            }else{
                throw PageNotFoundException::forPageNotFound();
            }
        }else{
            throw PageNotFoundException::forPageNotFound();
        }
        
    }

    public function guardar(){

        $res = array();

        $usuarioLogin = $this->request->getPost('usuario');

        $password = $this->request->getPost('password');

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

    public function eliminar(){

        $res = array();

        $usuarioLogin = $this->request->getPost('usuario');

        $Usuario = new UsuariosModel();

        $userInfo = $Usuario->consultarUsuario($usuarioLogin);
        
        if(!$userInfo){
            $res['respuesta'] = 'no';
            $res['msg'] = 'El usuario no se encuentra registrado';
            echo json_encode($res);
            exit();
        }

        $data = [
            'usu_usuario' => $usuarioLogin,
        ];
       
        $usuario = $Usuario->eliminar($data);

        if($usuario == true){
            $res['respuesta'] = 'si';
            $res['msg'] = 'El usuario se ha eliminado correctamente.';
        }else{
            $res['respuesta'] = 'no';
            $res['msg'] = 'No se ha podido eliminar el usuario';
        }

        echo json_encode($res);
        exit();
    }

    public function eliminarHistorial(){

        $res = array();

        $usuarioLogin = $this->request->getPost('usuario');

        $Usuario = new UsuariosModel();

        $userInfo = $Usuario->consultarHistorialUsuario($usuarioLogin);
        
        if(!$userInfo){
            $res['respuesta'] = 'no';
            $res['msg'] = 'El usuario no se encuentra registrado';
            echo json_encode($res);
            exit();
        }

        $data = [
            'ad_usuario' => $usuarioLogin,
        ];
       
        $usuario = $Usuario->eliminarHistorial($data);

        if($usuario == true){
            $res['respuesta'] = 'si';
            $res['msg'] = 'El historial del usuario se ha eliminado correctamente.';
        }else{
            $res['respuesta'] = 'no';
            $res['msg'] = 'No se ha podido eliminar el historial del usuario';
        }

        echo json_encode($res);
        exit();
    }
}
