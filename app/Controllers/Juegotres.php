<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Juegotres extends BaseController
{
    public function index()
    {
        $data['title'] = 'Este es el juego numero tres';
        $data['subtitle'] = 'Aqui desarrollaremos el juego numero tres';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";
        $data['spriteurl'] = "assets/img/";

        $this->smartyView('/templates/juegotres/body', $data);
    }
}
