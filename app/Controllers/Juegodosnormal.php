<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Juegodosnormal extends BaseController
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
        $data ['arrPalabrasCorrectas'] = [
            '0' => 'Pan', 
            '1' => 'Pato', 
            '2' => 'Pala', 
            '3' => 'Pepino', 
            '4' => 'Peine', 
            '5' => 'Pino', 
            '6' => 'Sol', 
            '7' => 'Nube', 
            '8' => 'Bata', 
            '9' => 'Buho', 
            '10' => 'Leche', 
            '11' => 'Mano', 
            '12' => 'Pie', 
            '13' => 'Boca', 
            '14' => 'Foca', 
            '15' => 'Maiz', 
            '16' => 'Ojo', 
            '17' => 'Cama', 
            '18' => 'Miel', 
            '19' => 'Mulo',
            '20' => 'Pico',
            '21' => 'Gallo', 
            '22' => 'Burro',
            '23' => 'Perro',
            '24' => 'Gato', 
            '25' => 'Vaca', 
            '26' => 'Pajaro',
            '27' => 'Leon', 
            '28' => 'Tigre',
            '29' => 'Jirafa',
            '30' => 'Elefante', 
            '31' => 'Mono',
            '32' => 'Avestruz',
            '33' => 'Gorila',
            '34' => 'Cerdo',
            '35' => 'Ropa', 
            '36' => 'Camisa',
            '37' => 'Camiseta',
            '38' => 'Chaqueta',
            '39' => 'Pantalon',
            '40' => 'Abrigo',
            '41' => 'Calcetines',
            '42' => 'Zapato', 
            '43' => 'Zapatilla',
            '44' => 'Falda',
            '45' => 'Vestido', 
            '46' => 'Chubasquero',
            '47' => 'Jersey',
            '48' => 'Chaleco',
            '49' => 'Sopa', 
            '50' => 'Galleta', 
            '51' => 'Dulce',
            '52' => 'Sal',
            '53' => 'Silla', 
            '54' => 'Television',
            '55' => 'Lampara',
            '56' => 'Cortinas',
            '57' => 'Mueble',
            '58' => 'Pared',
            '59' => 'Aseo',
            '60' => 'Cocina',
            '61' => 'Dormitorio',
            '62' => 'Tenedor',
            '63' => 'Cuchara',
            '64' => 'Ordenador',
            '65' => 'Juguetes',
            '66' => 'Pelota', 
            '67' => 'Balancin',
            '68' => 'Tobogan',
            '69' => 'Parque', 
            '70' => 'Chino',
            '71' => 'Churros',
            '72' => 'Chocolate',
            '73' => 'Vaso',
            '74' => 'Plato',
            '75' => 'Boligrafo',
            '76' => 'Lapiz',
            '77' => 'Goma',
            '78' => 'Pegamento',
            '79' => 'Aro',
            '80' => 'Pizarra',
            '81' => 'Tiza',
            '82' => 'Suelo', 
            '83' => 'Bolso',
            '84' => 'Mochila',
            '85' => 'Paraguas',
            '86' => 'Fuente',
            '87' => 'Indio',
            '88' => 'Seta',
            '89' => 'Buzon',
            '90' => 'Fuego',
            '91' => 'Botella', 
            '92' => 'Lobo', 
            '93' => 'Piano', 
            '94' => 'Guitarra',
            '95' => 'Payaso',
            '96' => 'Avion', 
            '97' => 'Coche',
            '98' => 'Delfin',
            '99' => 'Patines'
        ];
        $data ['arrPalabrasFalsas'] = [
            '0' => 'Quitano', 
            '1' => 'Fuca', 
            '2' => 'Galoche', 
            '3' => 'Codima', 
            '4' => 'Nojado', 
            '5' => 'Buja', 
            '6' => 'Niyaho', 
            '7' => 'Dabure', 
            '8' => 'Haguilla', 
            '9' => 'Rosuta', 
            '10' => 'Guepalo', 
            '11' => 'Keseto', 
            '12' => 'Loguta', 
            '13' => 'Cife', 
            '14' => 'Chapufo', 
            '15' => 'Pikinorra', 
            '16' => 'Juzo', 
            '17' => 'Lluva', 
            '18' => 'Xiqueza', 
            '19' => 'Tol',
            '20' => 'Tube',
            '21' => 'Plaba',
            '22' => 'Tilla',
            '23' => 'Alo',
            '24' => 'Blantu',
            '25' => 'Pleba',
            '26' => 'Quinope',
            '27' => 'Irlan',
            '28' => 'Paltema',
            '29' => 'Acteros',
            '30' => 'Lamiz',
            '31' => 'Pimon',
            '32' => 'Romulador',
            '33' => 'Education',
            '34' => 'Ciolo',
            '35' => 'Mocido',
            '36' => 'Pama',
            '37' => 'Polu',
            '38' => 'Vaco',
            '39' => 'Patu',
            '40' => 'Molo',
            '41' => 'Zoma',
            '42' => 'Toli',
            '43' => 'Tolenio',
            '44' => 'Yaso',
            '45' => 'Selota',
            '46' => 'Togogan',
            '47' => 'Tolumpio',
            '48' => 'Testido',
            '49' => 'Salra',
            '50' => 'Buri',
            '51' => 'Faco',
            '52' => 'Leun',
            '53' => 'Eletate',
            '54' => 'Nala',
            '55' => 'Nuno',
            '56' => 'Sita',
            '57' => 'Sindoa',
            '58' => 'Pirlo',
            '59' => 'Pun',
            '60' => 'Beno',
            '61' => 'Ticera',
            '62' => 'Pable',
            '63' => 'Codina',
            '64' => 'Silon',
            '65' => 'Useo',
            '66' => 'Curta',
            '67' => 'Eslu',
            '68' => 'Jale',
            '69' => 'Luli',
            '70' => 'Salepo',
            '71' => 'Todca',
            '72' => 'Calta',
            '73' => 'Lolti',
            '74' => 'Teledor',
            '75' => 'Chucara',
            '76' => 'Eschitorio',
            '77' => 'Solfa',
            '78' => 'Batera',
            '79' => 'Mani',
            '80' => 'Cabre',
            '81' => 'Puni',
            '82' => 'Trita',
            '83' => 'Picnel',
            '84' => 'Docotora',
            '85' => 'Pisicina',
            '86' => 'Cracol',
            '87' => 'Craeta',
            '88' => 'Libretos',
            '89' => 'Manaya',
            '90' => 'Hurosan',
            '91' => 'Cirola',
            '92' => 'Cotema',
            '93' => 'Comeda',
            '94' => 'Calonia',
            '95' => 'Side',
            '96' => 'Lurena',
            '97' => 'Fitarra',
            '98' => 'Cubascero',
            '99' => 'Capato'
        ];

        if(isset($_SESSION['usuario'])){
            $this->smartyView('/templates/juegodos/normal/body', $data);
        }else{
            throw PageNotFoundException::forPageNotFound();
        }
        
    }
}
