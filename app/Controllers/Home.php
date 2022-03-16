<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        $data['title'] = 'La Brujita Liz';
        $data['subtitle'] = 'Esta es una página web de la Brujita Liz';

        $this->smartyView('home', $data);
    }
}
