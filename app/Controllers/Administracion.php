<?php

namespace App\Controllers;
use App\Models\AdministracionModel;
use App\Controllers\BaseController;
use App\Controllers\Login;


class Administracion extends BaseController
{

    public function __construct()
    {
        helper('url');
        
    }


    public function guardar(){

        $session = \Config\Services::session();

        $res = array();

        $arrayDatos = $this->request->getJSON();
        $arrayDatos = (array) $arrayDatos;
    
        $usuario = $session->get('usuario');

        if(!$usuario){
            $usuario = 'No logueado';
        }

        $Administracion = new AdministracionModel();

        $data = [
            'ad_aciertos'   => $arrayDatos['aciertos'],
            'ad_fallos'     => $arrayDatos['fallos'],
            'ad_juego'      => $arrayDatos['juego'],
            'ad_dificultad' => $arrayDatos['dificultad'],
            'ad_usuario'    => $usuario,
            'ad_puntuacion' => $arrayDatos['puntuacion'],
        ];
       
        $datos = $Administracion->guardar($data);

        if($datos){
            $res['respuesta'] = 'si';
            $res['msg'] = 'Se enviaron los datos a la base de datos correctamente';
        }else{
            $res['respuesta'] = 'no';
            $res['msg'] = 'No se ha podido enviar los datos a la base de datos.';
        }

        echo json_encode($res);
        exit();
    }
}