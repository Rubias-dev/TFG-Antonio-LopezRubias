<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Admin extends BaseController
{

    public function index()
    {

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
