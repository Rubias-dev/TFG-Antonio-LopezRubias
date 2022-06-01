<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Juegodosdificil extends BaseController
{
    public function index()
    {

        $session = \Config\Services::session();
        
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
            $rand = rand(0, 99);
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
        $data['spriteurl'] = "public/assets/img/";
        $data['array'] = [
            '0' => $array[0],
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
        $data['arrSonidosCorrectos'] = [
            '0' =>  'pan', 
            '1' =>  'pato', 
            '2' =>  'pala', 
            '3' =>  'pepino', 
            '4' =>  'peine', 
            '5' =>  'pino', 
            '6' =>  'sol', 
            '7' =>  'nube', 
            '8' =>  'bata', 
            '9' =>  'buho', 
            '10' => 'leche', 
            '11' => 'mano', 
            '12' => 'pie', 
            '13' => 'boca', 
            '14' => 'foca', 
            '15' => 'maiz', 
            '16' => 'ojo', 
            '17' => 'cama', 
            '18' => 'miel', 
            '19' => 'mulo',
            '20' => 'pico',
            '21' => 'gallo', 
            '22' => 'burro',
            '23' => 'perro',
            '24' => 'gato', 
            '25' => 'vaca', 
            '26' => 'pajaro',
            '27' => 'leon', 
            '28' => 'tigre',
            '29' => 'jirafa',
            '30' => 'elefante', 
            '31' => 'mono',
            '32' => 'avestruz',
            '33' => 'gorila',
            '34' => 'cerdo',
            '35' => 'ropa', 
            '36' => 'camisa',
            '37' => 'camiseta',
            '38' => 'chaqueta',
            '39' => 'pantalon',
            '40' => 'abrigo',
            '41' => 'calcetines',
            '42' => 'zapato', 
            '43' => 'zapatilla',
            '44' => 'falda',
            '45' => 'vestido', 
            '46' => 'chubasquero',
            '47' => 'jersey',
            '48' => 'chaleco',
            '49' => 'sopa', 
            '50' => 'galleta', 
            '51' => 'dulce',
            '52' => 'sal',
            '53' => 'silla', 
            '54' => 'television',
            '55' => 'lampara',
            '56' => 'cortinas',
            '57' => 'mueble',
            '58' => 'pared',
            '59' => 'aseo',
            '60' => 'cocina',
            '61' => 'dormitorio',
            '62' => 'tenedor',
            '63' => 'cuchara',
            '64' => 'ordenador',
            '65' => 'juguetes',
            '66' => 'pelota', 
            '67' => 'balancin',
            '68' => 'tobogan',
            '69' => 'parque', 
            '70' => 'chino',
            '71' => 'churros',
            '72' => 'chocolate',
            '73' => 'vaso',
            '74' => 'plato',
            '75' => 'boligrafo',
            '76' => 'lapiz',
            '77' => 'goma',
            '78' => 'pegamento',
            '79' => 'aro',
            '80' => 'pizarra',
            '81' => 'tiza',
            '82' => 'suelo', 
            '83' => 'bolso',
            '84' => 'mochila',
            '85' => 'paraguas',
            '86' => 'fuente',
            '87' => 'indio',
            '88' => 'seta',
            '89' => 'buzon',
            '90' => 'fuego',
            '91' => 'botella', 
            '92' => 'lobo', 
            '93' => 'piano', 
            '94' => 'guitarra',
            '95' => 'payaso',
            '96' => 'avion', 
            '97' => 'coche',
            '98' => 'delfin',
            '99' => 'patines'
        ];
        $data ['arrSonidosFalsos'] = [
            '0' =>  'quitano', 
            '1' =>  'fuca', 
            '2' =>  'galoche', 
            '3' =>  'codima', 
            '4' =>  'nojado', 
            '5' =>  'buja', 
            '6' =>  'niyaho', 
            '7' =>  'dabure', 
            '8' =>  'haguilla', 
            '9' =>  'rosuta', 
            '10' => 'guepalo', 
            '11' => 'keseto', 
            '12' => 'loguta', 
            '13' => 'cife', 
            '14' => 'chapufo', 
            '15' => 'pikinorra', 
            '16' => 'juzo', 
            '17' => 'lluva', 
            '18' => 'xiqueza', 
            '19' => 'tol',
            '20' => 'tube',
            '21' => 'plaba',
            '22' => 'tilla',
            '23' => 'alo',
            '24' => 'blantu',
            '25' => 'pleba',
            '26' => 'quinope',
            '27' => 'irlan',
            '28' => 'paltema',
            '29' => 'acteros',
            '30' => 'lamiz',
            '31' => 'pimon',
            '32' => 'romulador',
            '33' => 'education',
            '34' => 'ciolo',
            '35' => 'mocido',
            '36' => 'pama',
            '37' => 'polu',
            '38' => 'vaco',
            '39' => 'patu',
            '40' => 'molo',
            '41' => 'zoma',
            '42' => 'toli',
            '43' => 'tolenio',
            '44' => 'yaso',
            '45' => 'selota',
            '46' => 'togogan',
            '47' => 'tolumpio',
            '48' => 'testido',
            '49' => 'salra',
            '50' => 'buri',
            '51' => 'faco',
            '52' => 'leun',
            '53' => 'eletate',
            '54' => 'nala',
            '55' => 'nuno',
            '56' => 'sita',
            '57' => 'sindoa',
            '58' => 'pirlo',
            '59' => 'pun',
            '60' => 'beno',
            '61' => 'ticera',
            '62' => 'pable',
            '63' => 'codina',
            '64' => 'silon',
            '65' => 'useo',
            '66' => 'curta',
            '67' => 'eslu',
            '68' => 'jale',
            '69' => 'luli',
            '70' => 'salepo',
            '71' => 'todca',
            '72' => 'calta',
            '73' => 'lolti',
            '74' => 'teledor',
            '75' => 'chucara',
            '76' => 'eschitorio',
            '77' => 'solfa',
            '78' => 'batera',
            '79' => 'mani',
            '80' => 'cabre',
            '81' => 'puni',
            '82' => 'trita',
            '83' => 'picnel',
            '84' => 'docotora',
            '85' => 'oisicina',
            '86' => 'cracol',
            '87' => 'craeta',
            '88' => 'libretos',
            '89' => 'manaya',
            '90' => 'hurosan',
            '91' => 'cirola',
            '92' => 'cotema',
            '93' => 'comeda',
            '94' => 'calonia',
            '95' => 'side',
            '96' => 'lurena',
            '97' => 'fitarra',
            '98' => 'cubascero',
            '99' => 'capato'
        ];


        if(isset($_SESSION['usuario'])){
            $this->smartyView('/templates/juegodos/dificil/body', $data);
        }else{
            throw PageNotFoundException::forPageNotFound();
        }
        
    }
}
