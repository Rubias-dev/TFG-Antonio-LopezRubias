<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Juegouno extends BaseController
{
    public function index()
    {
        $data['title'] = 'Este es el juego numero uno';
        $data['subtitle'] = 'Aqui desarrollaremos el juego numero uno';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";
        $data['spriteurl'] = "assets/img/";

        $this->smartyView('/templates/juegouno/body', $data);
    }
}
