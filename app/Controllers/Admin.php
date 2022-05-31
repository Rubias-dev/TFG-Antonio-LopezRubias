<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\AdministracionModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use LengthException;

class Admin extends BaseController
{

    public function index() {

        $session = \Config\Services::session();

        $data['title'] = 'Gestion de Administrador';
        $data['subtitle'] = 'Datos de los usuarios';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";

        if(isset($_SESSION['usuario'])){
            $data['sesion'] = $_SESSION['usuario'];
        }else{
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


        $datosJuegos = new AdministracionModel();
        $datosLogged = $datosJuegos->getAllItemsAdmin();
    

        $arrId = $datosJuegos->getItemsAdmin('ad_id');
        $arrUsuarios = $datosJuegos->getItemsAdmin('ad_usuario');
        $arrJuegos = $datosJuegos->getItemsAdmin('ad_juego');
        $arrDificultad = $datosJuegos->getItemsAdmin('ad_dificultad');
        $arrAciertos = $datosJuegos->getItemsAdmin('ad_aciertos');
        $arrFallos = $datosJuegos->getItemsAdmin('ad_fallos');
        $arrPuntuaciones = $datosJuegos->getItemsAdmin('ad_puntuacion');
        $arrFechas = $datosJuegos->getItemsAdmin('ad_fecha');
      
        $data['items'] = array();

        $numAllDatos = count($datosLogged);
        


        for ($i=0 ; $i<$numAllDatos ; $i++){
            array_push($data['items'], array(
                "id" => $arrId[$i]['ad_id'],
                "usuario" => $arrUsuarios[$i]['ad_usuario'],
                "juego" => $arrJuegos[$i]['ad_juego'],
                "dificultad" => $arrDificultad[$i]['ad_dificultad'],
                "aciertos" => $arrAciertos[$i]['ad_aciertos'],
                "fallos" => $arrFallos[$i]['ad_fallos'],
                "puntuacion" => $arrPuntuaciones[$i]['ad_puntuacion'],
                "fecha" => $arrFechas[$i]['ad_fecha']
            ));
        }


        if(isset($_SESSION['type'])){
            if($_SESSION['type'] == 'admin'){
                $this->smartyView('/templates/admin/body', $data);
            }else{
                throw PageNotFoundException::forPageNotFound();
            }
        }else{
            throw PageNotFoundException::forPageNotFound();
        }
        
    }


}
