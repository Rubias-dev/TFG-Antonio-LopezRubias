<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use App\Controllers\BaseController;
use App\Controllers\Login;
use App\Models\AdministracionModel;

class Home extends BaseController
{

    public function index()
    {

        $data['title'] = 'Login';
        $data['subtitle'] = 'Inicie sesion en el sistema';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";

        $this->smartyView('/templates/login/body', $data);
    }
    public function goHome()
    {
        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        if (isset($_SESSION['usuario'])) {
            $data['sesion'] = $_SESSION['usuario'];
        } else {
            $data['sesion'] = '';
        }
        if (isset($_SESSION['type'])) {
            if ($_SESSION['type'] == 'admin') {
                $data['admin'] = 'admin';
            }else{
                $data['admin'] = '';
            }
        }else{
            $data['admin'] = '';
        }


        $this->smartyView('/templates/mainpage/body', $data);
    }

    public function dificultadJuegoUno()
    {

        $session = \Config\Services::session();

        $data['title'] = 'La brujita Liz';
        $data['subtitle'] = 'Selecciona la dificultad que desees';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if (isset($_SESSION['usuario'])) {
            $data['sesion'] = $_SESSION['usuario'];
        } else {
            $data['sesion'] = '';
        }
        if (isset($_SESSION['type'])) {
            if ($_SESSION['type'] == 'admin') {
                $data['admin'] = 'admin';
            }else{
                $data['admin'] = '';
            }
        }else{
            $data['admin'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegouno/body', $data);
    }

    public function dificultadJuegoDos()
    {

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if (isset($_SESSION['usuario'])) {
            $data['sesion'] = $_SESSION['usuario'];
        } else {
            $data['sesion'] = '';
        }
        if (isset($_SESSION['type'])) {
            if ($_SESSION['type'] == 'admin') {
                $data['admin'] = 'admin';
            }else{
                $data['admin'] = '';
            }
        }else{
            $data['admin'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegodos/body', $data);
    }

    public function dificultadJuegoTres()
    {

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if (isset($_SESSION['usuario'])) {
            $data['sesion'] = $_SESSION['usuario'];
        } else {
            $data['sesion'] = '';
        }
        if (isset($_SESSION['type'])) {
            if ($_SESSION['type'] == 'admin') {
                $data['admin'] = 'admin';
            }else{
                $data['admin'] = '';
            }
        }else{
            $data['admin'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegotres/body', $data);
    }


    public function dificultadJuegoCuatro()
    {

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if (isset($_SESSION['usuario'])) {
            $data['sesion'] = $_SESSION['usuario'];
        } else {
            $data['sesion'] = '';
        }
        if (isset($_SESSION['type'])) {
            if ($_SESSION['type'] == 'admin') {
                $data['admin'] = 'admin';
            }else{
                $data['admin'] = '';
            }
        }else{
            $data['admin'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegocuatro/dificultad/body', $data);
    }

    public function juegoCuatroNormal()
    {

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if (isset($_SESSION['usuario'])) {
            $data['sesion'] = $_SESSION['usuario'];
        } else {
            $data['sesion'] = '';
        }
        if (isset($_SESSION['type'])) {
            if ($_SESSION['type'] == 'admin') {
                $data['admin'] = 'admin';
            }else{
                $data['admin'] = '';
            }
        }else{
            $data['admin'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegocuatro/normal/body', $data);
    }

    public function juegoCuatroDificil()
    {

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if (isset($_SESSION['usuario'])) {
            $data['sesion'] = $_SESSION['usuario'];
        } else {
            $data['sesion'] = '';
        }
        if (isset($_SESSION['type'])) {
            if ($_SESSION['type'] == 'admin') {
                $data['admin'] = 'admin';
            }else{
                $data['admin'] = '';
            }
        }else{
            $data['admin'] = '';
        }

        $this->smartyView('/templates/seleccionarDificultad/juegocuatro/dificil/body', $data);
    }

    public function profile()
    {

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        $data['spriteurl'] = "public/assets/img/";
        if (isset($_SESSION['usuario'])) {
            $data['sesion'] = $_SESSION['usuario'];
        } else {
            $data['sesion'] = '';
        }
        if (isset($_SESSION['type'])) {
            if ($_SESSION['type'] == 'admin') {
                $data['admin'] = 'admin';
            }else{
                $data['admin'] = '';
            }
        }else{
            $data['admin'] = '';
        }
        $data['itemsUsuario'] = array();

        $datosJuegos = new AdministracionModel();
        if(isset($_SESSION['usuario'])){
            $datosUsuario = $datosJuegos->consultarUsuario($_SESSION['usuario']);
        }else{
            $datosUsuario = '';
        }

        $numDatosUsuario = count($datosUsuario);

        $arrJuegos = $datosJuegos->getItemsAdmin('ad_juego');
        $arrDificultad = $datosJuegos->getItemsAdmin('ad_dificultad');
        $arrAciertos = $datosJuegos->getItemsAdmin('ad_aciertos');
        $arrFallos = $datosJuegos->getItemsAdmin('ad_fallos');
        $arrPuntuaciones = $datosJuegos->getItemsAdmin('ad_puntuacion');
        $arrFechas = $datosJuegos->getItemsAdmin('ad_fecha');
      
        for ($i=0 ; $i<$numDatosUsuario ; $i++){
            array_push($data['itemsUsuario'], array(
                "juego" => $arrJuegos[$i]['ad_juego'],
                "dificultad" => $arrDificultad[$i]['ad_dificultad'],
                "aciertos" => $arrAciertos[$i]['ad_aciertos'],
                "fallos" => $arrFallos[$i]['ad_fallos'],
                "puntuacion" => $arrPuntuaciones[$i]['ad_puntuacion'],
                "fecha" => $arrFechas[$i]['ad_fecha']
            ));
        }

        $this->smartyView('/templates/profile/body', $data);
    }
}
