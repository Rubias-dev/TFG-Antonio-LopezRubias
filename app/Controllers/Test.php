<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Test extends BaseController
{
    public function index()
    {
        $data['title'] = 'Smarty funciona';
        $data['subtitle'] = 'Smarty esta funcionando y no se ni como';

        $this->smartyView('test', $data);
    }
}
