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

    public function dificultadJuegoUno(){

        $session = \Config\Services::session();

        $data['title'] = 'La brujita Liz';
        $data['subtitle'] = 'Selecciona la dificultad que desees';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if(isset($_SESSION['usuario'])){
            $data['sesion'] = $_SESSION['usuario'];
        }else{
            $data['sesion'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegouno/body', $data);
    }

    public function dificultadJuegoDos(){

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if(isset($_SESSION['usuario'])){
            $data['sesion'] = $_SESSION['usuario'];
        }else{
            $data['sesion'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegodos/body', $data);
    }

    public function dificultadJuegoTres(){

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if(isset($_SESSION['usuario'])){
            $data['sesion'] = $_SESSION['usuario'];
        }else{
            $data['sesion'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegotres/body', $data);
    }

}
