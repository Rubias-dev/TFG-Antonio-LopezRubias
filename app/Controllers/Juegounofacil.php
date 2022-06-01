<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Juegounofacil extends BaseController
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
            $rand = rand(0, 31);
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



        $data['title'] = 'Este es el juego numero uno';
        $data['subtitle'] = 'Aqui desarrollaremos el juego numero uno';
        $data['baseurl'] = 'http://localhost/tfg/';
        $data['viewurl'] = $_SERVER['DOCUMENT_ROOT']."/tfg/app/Views/templates/";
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
        $data['sprites'] = [
            '0' =>  'pelota', 
            '1' =>  'foca', 
            '2' =>  'galleta', 
            '3' =>  'camara', 
            '4' =>  'botella', 
            '5' =>  'zapato', 
            '6' =>  'paloma', 
            '7' =>  'pinocho', 
            '8' =>  'camilla', 
            '9' =>  'camisa', 
            '10' => 'caro', 
            '11' => 'pecera', 
            '12' => 'vela', 
            '13' => 'candado', 
            '14' => 'lago', 
            '15' => 'kimono', 
            '16' => 'carpeta', 
            '17' => 'cola', 
            '18' => 'mapache', 
            '19' => 'pirata',
            '20' => 'corbata',
            '21' => 'pantalon',
            '22' => 'mesilla',
            '23' => 'caracol',
            '24' => 'piedra',
            '25' => 'platano',
            '26' => 'camisa',
            '27' => 'molino',
            '28' => 'medusa',
            '29' => 'cometa',
            '30' => 'bocadillo',
            '31' => 'leche',
        ];
        $data['phrase'] = [
            '0' => 'Si a PELOTA le quitamos TA queda...', 
            '1' => 'Si a FOCA le quitamos F queda...', 
            '2' => 'Si a GALLETA le quitamos LLE queda...', 
            '3' => 'Si a CAMARA le quitamos RA queda...', 
            '4' => 'Si a BOTELLA le quitamos LLA queda...', 
            '5' => 'Si a ZAPATO le quitamos ZA queda...', 
            '6' => 'Si a PALOMA le quitamos MA queda...', 
            '7' => 'Si a PINOCHO le quitamos CHO queda...', 
            '8' => 'Si a CAMILLA le quitamos MI queda...', 
            '9' => 'Si a CAMISA le quitamos MI queda...', 
            '10' => 'Si a CARO le quitamos C queda...', 
            '11' => 'Si a PECERA le quitamos CE queda...', 
            '12' => 'Si a NOVELA le quitamos NO queda...', 
            '13' => 'Si a CANDADO le quitamos CAN queda...', 
            '14' => 'Si a LAGUNA le quitamos AG queda...', 
            '15' => 'Si a KIMONO le quitamos KI queda...', 
            '16' => 'Si a CARPETA le quitamos PE queda...', 
            '17' => 'Si a COLA le quitamos C queda...', 
            '18' => 'Si a MAPACHE le quitamos CHE queda...', 
            '19' => 'Si a PIRATA le quitamos PI queda...',
            '20' => 'Si a CORBATA le quitamos COR queda...',
            '21' => 'Si a PANTALON le quitamos PAN queda...',
            '22' => 'Si a MESILLA le quitamos ME queda...',
            '23' => 'Si a CARACOL le quitamos COL queda...',
            '24' => 'Si a PIEDRA le quitamos DRA queda...',
            '25' => 'Si a PLATANO le quitamos NO queda...',
            '26' => 'Si a CAMISA le quitamos CA queda...',
            '27' => 'Si a MOLINO le quitamos LI queda...',
            '28' => 'Si a MEDUSA le quitamos DU queda...',
            '29' => 'Si a COMETA le quitamos TA queda...',
            '30' => 'Si a BOCATA le quitamos TA queda...',
            '31' => 'Si a LECHERO le quitamos RO queda...'
        ];
        $data['arrPalabrasCorrectas'] = [
            '0' =>  'Pelo', 
            '1' =>  'Oca', 
            '2' =>  'Gata', 
            '3' =>  'Cama', 
            '4' =>  'Bote', 
            '5' =>  'Pato', 
            '6' =>  'Palo', 
            '7' =>  'Pino', 
            '8' =>  'Calla', 
            '9' =>  'Casa', 
            '10' => 'Aro', 
            '11' => 'Pera', 
            '12' => 'Vela', 
            '13' => 'Dado', 
            '14' => 'Luna', 
            '15' => 'Mono', 
            '16' => 'Carta', 
            '17' => 'Ola', 
            '18' => 'Mapa', 
            '19' => 'Rata',
            '20' => 'Bata',
            '21' => 'Talon',
            '22' => 'Silla',
            '23' => 'Cara',
            '24' => 'Pie',
            '25' => 'Plata',
            '26' => 'Misa',
            '27' => 'Mono',
            '28' => 'Mesa',
            '29' => 'Come',
            '30' => 'Boca',
            '31' => 'Leche', 
        ];
        $data['arrPalabrasFalsas1'] = [
            '0' => 'Palo', 
            '1' => 'Ata', 
            '2' => 'Gota', 
            '3' => 'Maca', 
            '4' => 'Bate', 
            '5' => 'Pota', 
            '6' => 'Pola', 
            '7' => 'Poni', 
            '8' => 'Colla', 
            '9' => 'Cosa', 
            '10' => 'Faro', 
            '11' => 'Peca', 
            '12' => 'Vale', 
            '13' => 'Dedo', 
            '14' => 'Nula', 
            '15' => 'Mano', 
            '16' => 'Carto', 
            '17' => 'Aro', 
            '18' => 'Palma', 
            '19' => 'Tara',
            '20' => 'Bate',
            '21' => 'Lona',
            '22' => 'Salli',
            '23' => 'Caro',
            '24' => 'Pia',
            '25' => 'Plano',
            '26' => 'Mesa',
            '27' => 'Mano',
            '28' => 'Mosa',
            '29' => 'Cama',
            '30' => 'Cabo',
            '31' => 'Locha', 
        ];
/*         $data['arrPalabrasFalsas2'] = [
            '0' => 'Tela', 
            '1' => 'Oco', 
            '2' => 'Taga', 
            '3' => 'Coma', 
            '4' => 'Bota', 
            '5' => 'Pata', 
            '6' => 'Pala', 
            '7' => 'Nipo', 
            '8' => 'Calle', 
            '9' => 'Cesa', 
            '10' => 'Oro', 
            '11' => 'Para', 
            '12' => 'Leva', 
            '13' => 'Duda', 
            '14' => 'Lana', 
            '15' => 'Mona', 
            '16' => 'Corta', 
            '17' => 'Olla', 
            '18' => 'Mopa', 
            '19' => 'Trata',
            '20' => 'Bota',
            '21' => 'Lonta',
            '22' => 'Sello',
            '23' => 'Aro',
            '24' => 'Pei',
            '25' => 'Plato',
            '26' => 'Masa',
            '27' => 'Moto',
            '28' => 'Masa',
            '29' => 'Coma',
            '30' => 'Bata',
            '31' => 'Lache', 
        ]; */
        $data['tituloSonidos'] = [
            '0' =>  'tituloPelota', 
            '1' =>  'tituloFoca', 
            '2' =>  'tituloGalleta', 
            '3' =>  'tituloCamara', 
            '4' =>  'tituloBotella', 
            '5' =>  'tituloZapato', 
            '6' =>  'tituloPaloma', 
            '7' =>  'tituloPinocho', 
            '8' =>  'tituloCamilla', 
            '9' =>  'tituloCamisa', 
            '10' => 'tituloCaro', 
            '11' => 'tituloPecera', 
            '12' => 'tituloNovela', 
            '13' => 'tituloCandado', 
            '14' => 'tituloLaguna', 
            '15' => 'tituloKimono', 
            '16' => 'tituloCarpeta', 
            '17' => 'tituloCola', 
            '18' => 'tituloMapache', 
            '19' => 'tituloPirata',
            '20' => 'tituloCorbata',
            '21' => 'tituloPantalon',
            '22' => 'tituloMesilla',
            '23' => 'tituloCaracol',
            '24' => 'tituloPiedra',
            '25' => 'tituloPlatano',
            '26' => 'tituloCamisa2',
            '27' => 'tituloMolino',
            '28' => 'tituloMedusa',
            '29' => 'tituloCometa',
            '30' => 'tituloBocata',
            '31' => 'tituloLechero',
        ];
        $data['sonidosCorrectos'] = [
            '0' =>  'pelo',
            '1' =>  'oca',
            '2' =>  'gata',
            '3' =>  'cama',
            '4' =>  'bote',
            '5' =>  'pato',
            '6' =>  'palo',
            '7' =>  'pino',
            '8' =>  'calla',
            '9' =>  'casa',
            '10' => 'aro',
            '11' => 'pera',
            '12' => 'vela',
            '13' => 'dado',
            '14' => 'luna',
            '15' => 'mono',
            '16' => 'carta',
            '17' => 'ola',
            '18' => 'mapa',
            '19' => 'rata',
            '20' => 'bata',
            '21' => 'talon',
            '22' => 'silla',
            '23' => 'cara',
            '24' => 'pie',
            '25' => 'plata',
            '26' => 'misa',
            '27' => 'mono',
            '28' => 'mesa',
            '29' => 'come',
            '30' => 'boca',
            '31' => 'leche '
        ];
        $data['sonidosFalsos'] = [
            '0' =>  'palo', 
            '1' =>  'ata', 
            '2' =>  'gota', 
            '3' =>  'maca', 
            '4' =>  'bate', 
            '5' =>  'pota', 
            '6' =>  'pola', 
            '7' =>  'poni', 
            '8' =>  'colla', 
            '9' =>  'cosa', 
            '10' => 'faro', 
            '11' => 'peca', 
            '12' => 'vale', 
            '13' => 'dedo', 
            '14' => 'nula', 
            '15' => 'mano', 
            '16' => 'carto', 
            '17' => 'aro', 
            '18' => 'palma', 
            '19' => 'tara',
            '20' => 'bate',
            '21' => 'lona',
            '22' => 'salli',
            '23' => 'caro',
            '24' => 'pia',
            '25' => 'plano',
            '26' => 'mesa',
            '27' => 'mano',
            '28' => 'mosa',
            '29' => 'cama',
            '30' => 'cabo',
            '31' => 'locha', 
        ];

        if(isset($_SESSION['usuario'])){
            $this->smartyView('/templates/juegouno/facil/body', $data);
        }else{
            throw PageNotFoundException::forPageNotFound();
        }
        
       
    }
}
