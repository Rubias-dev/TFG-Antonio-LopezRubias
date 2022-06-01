<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\AdministracionModel;
use App\Models\UsuariosModel;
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
        $data['spriteurl'] = "public/assets/img/";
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
        $arrHoras = $datosJuegos->getItemsAdmin('ad_hora');
      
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
                "fecha" => $arrFechas[$i]['ad_fecha'],
                "hora" => $arrHoras[$i]['ad_hora'],
            ));
        }

        $datosJuegosUsuarios = new AdministracionModel();
        $datosLoggedUsuarios = $datosJuegosUsuarios->getAllItemsUsuariosAdmin();
    

        $arrIdUsuarios = $datosJuegosUsuarios->getItemsUsuariosAdmin('usu_id');
        $arrUsuariosUsuarios = $datosJuegosUsuarios->getItemsUsuariosAdmin('usu_usuario');
        $arrPasswordUsuarios = $datosJuegosUsuarios->getItemsUsuariosAdmin('usu_password');
        $arrTypeUsuarios = $datosJuegosUsuarios->getItemsUsuariosAdmin('usu_type');
       /*  $arrActiveUsuarios = $datosJuegosUsuarios->getItemsUsuariosAdmin('usu_active'); */
       
        $data['itemsUsuarios'] = array();

        $numAllDatosUsuarios = count($datosLoggedUsuarios);
        

        for ($j=0 ; $j<$numAllDatosUsuarios ; $j++){
            array_push($data['itemsUsuarios'], array(
                "id" => $arrIdUsuarios[$j]['usu_id'],
                "usuario" => $arrUsuariosUsuarios[$j]['usu_usuario'],
                "password" => $arrPasswordUsuarios[$j]['usu_password'],
                "type" => $arrTypeUsuarios[$j]['usu_type'],
                /* "active" => $arrActiveUsuarios[$j]['usu_active'], */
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

    public function eliminarUsuario(){

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";

        if(isset($_SESSION['type'])){
            if($_SESSION['type'] == 'admin'){
                $this->smartyView('/templates/eliminarUsuarios/body', $data);
            }else{
                throw PageNotFoundException::forPageNotFound();
            }
        }else{
            throw PageNotFoundException::forPageNotFound();
        }
    }

    public function eliminarHistorial(){

        $session = \Config\Services::session();

        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";

        if(isset($_SESSION['type'])){
            if($_SESSION['type'] == 'admin'){
                $this->smartyView('/templates/eliminarHistorial/body', $data);
            }else{
                throw PageNotFoundException::forPageNotFound();
            }
        }else{
            throw PageNotFoundException::forPageNotFound();
        }
    }

    public function activarUsuario(){

        $res = array();

        $id = $this->request->getPost('id');
        $active = $this->request->getPost('active');

        $Usuario = new UsuariosModel();

        $usuario = $Usuario->getUsuarioById($id);

        if($usuario){
            $data = [
                'usu_active' => $active,
            ];

            $Usuario->activeUsuario($id,$data);

            $res['respuesta'] = 'si';
            $res['msg'] = 'Usuario encontrado';
            echo json_encode($res);

        }else{
            $res['respuesta'] = 'no';
            $res['msg'] = 'No se ha encontrado al usuario';
            echo json_encode($res);
            exit();
        }
        
        
        
        
    }


}
