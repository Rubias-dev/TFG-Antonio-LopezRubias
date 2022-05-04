<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Juegodos extends BaseController
{
    public function index()
    {
        $data['title'] = 'Este es el juego numero dos';
        $data['subtitle'] = 'Aqui desarrollaremos el juego numero uno';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";
        $data['spriteurl'] = "assets/img/";

        $this->smartyView('/templates/juegodos/body', $data);
    }
}
