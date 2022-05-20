<?php

namespace App\Controllers;
use App\Models\UsuariosModel;
use App\Controllers\BaseController;
use App\Controllers\Login;

class Home extends BaseController
{

    public function index()
    {

        $data['title'] = 'Login';
        $data['subtitle'] = 'Inicie sesion en el sistema';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";

        $this->smartyView('/templates/login/body', $data);
    }
    public function goHome()
    {
        $session = \Config\Services::session();
         
        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";
        if(isset($_SESSION['usuario'])){
            $data['sesion'] = $_SESSION['usuario'];
        }else{
            $data['sesion'] = '';
        }

        $this->smartyView('/templates/mainpage/body', $data);
    }

}
