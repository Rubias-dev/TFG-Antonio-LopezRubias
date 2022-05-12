<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Juegodos extends BaseController
{
    public function index()
    {

        //Funcion para numeros aleatorios sin repeticion  concretando el numero a generar y el rango
        $array[]= null;
        $n0 = 0;
        $n1 = 0;
        $n2 = 0;
        $n3 = 0;
        $n4 = 0;
        $n5 = 0;
        $n6 = 0;
        $n7 = 0;
        $n8 = 0;
        $n9 = 0;
    
        # buscamos 10 números aleatorios, verificando que no se repitan 
        $pos = 0;
        while (1) {
            $rand = rand(0, 19);
            $repetido = false;
            for ($i = 0; $i <= $pos; $i++) {
                if (${"n" . $i} == $rand) {
                    $repetido = true;
                }
            }
            if ($repetido == false) {
                ${"n" . $pos} = $rand;
                $array[$pos] = $rand;
                $pos++;
                if ($pos == 10) {
                    break;
                }
            }
        }


        $data['title'] = 'Este es el juego numero dos';
        $data['subtitle'] = 'Aqui desarrollaremos el juego numero uno';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT'] . "/tfg/app/Views/templates/";
        $data['spriteurl'] = "assets/img/";
        $data['level'] = 1;
        $data['array'] = [
            '0' => 1,
            '1' => $array[1],
            '2' => $array[2],
            '3' => $array[3],
            '4' => $array[4],
            '5' => $array[5],
            '6' => $array[6],
            '7' => $array[7],
            '8' => $array[8],
            '9' => $array[9]
        ];
        $data ['arrPalabrasCorrectas'] = [
            '0' => 'Cuerda', 
            '1' => 'Silla', 
            '2' => 'Mesa', 
            '3' => 'Coche', 
            '4' => 'Ventana', 
            '5' => 'Vela', 
            '6' => 'Zapato', 
            '7' => 'Zumo', 
            '8' => 'Oca', 
            '9' => 'Medusa', 
            '10' => 'Mapache', 
            '11' => 'Luna', 
            '12' => 'Misa', 
            '13' => 'Cometa', 
            '14' => 'Palo', 
            '15' => 'Botella', 
            '16' => 'Boca', 
            '17' => 'Pecera', 
            '18' => 'Mono', 
            '19' => 'Paloma'
        ];
        $data ['arrPalabrasFalsas'] = [
            '0' => 'Asd',
            '1' => 'Fgh',
            '2' => 'Vbn',
            '3' => 'Gty',
            '4' => 'Jui',
            '5' => 'Mnb',
            '6' => 'Kli',
            '7' => 'Pol',
            '8' => 'Kuy',
            '9' => 'Pliu',
            '10' => 'Plyt',
            '11' => 'Gto',
            '12' => 'Htr',
            '13' => 'Jhg',
            '14' => 'Frt', 
            '15' => 'Iopl',
            '16' => 'Jhgf',
            '17' => 'Lpl',
            '18' => 'Nb',
            '19' => 'Kjuioy'
        ];

        $this->smartyView('/templates/juegodos/body', $data);
    }
}
