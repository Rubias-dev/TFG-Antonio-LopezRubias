<?php

namespace Config;

class SmartyConfig {
    //definir las carpetas de configuracion de Smarty
    public static $configDirs = [

        'templateDir' => APPPATH . 'Views',
        'compileDir'  => APPPATH . 'Templates_c',
        'cacheDir'    => APPPATH . 'Cache',
        'configDir'   => APPPATH . 'Config'
    ];

    public static $fileExtension = 'php';
}