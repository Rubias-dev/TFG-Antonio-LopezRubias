<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Juegotres extends BaseController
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
              $rand = rand(0, 47);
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

        $data['title'] = 'Este es el juego numero tres';
        $data['subtitle'] = 'Aqui desarrollaremos el juego numero tres';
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
        $data ['arrCorrectasUno'] = [
            '0' => 'Queso',
            '1' => 'Lobo',
            '2' => 'Caballo',
            '3' => 'Cebolla',
            '4' => 'Pata',
            '5' => 'Veinte',
            '6' => 'Hielo',
            '7' => 'Abuelo',
            '8' => 'Floja',
            '9' => 'Zapato',
            '10' => 'Tejado',
            '11' => 'Playa',
            '12' => 'Gaviota',
            '13' => 'Raton',
            '14' => 'Anillo',
            '15' => 'Ballena',
            '16' => 'Boton',
            '17' => 'Vestido',
            '18' => 'Pato',
            '19' => 'Lechuga',
            '20' => 'Fresa',
            '21' => 'Avion',
            '22' => 'Dinero',
            '23' => 'Galleta',
            '24' => 'Oveja',
            '25' => 'Campana',
            '26' => 'Guante',
            '27' => 'Rojo',
            '28' => 'Barco',
            '29' => 'Bota',
            '30' => 'Mano',
            '31' => 'Conejo',
            '32' => 'Sol',
            '33' => 'Maleta',
            '34' => 'Marcador',
            '35' => 'Botella',
            '36' => 'Cuna',
            '37' => 'Rosa',
            '38' => 'Bombilla',
            '39' => 'Silla',
            '40' => 'Helado',
            '41' => 'Elefante',
            '42' => 'Kilo',
            '43' => 'Maraca',
            '44' => 'Rama',
            '45' => 'Ropa',
            '46' => 'Naranja',
            '47' => 'Oruga'
        ];
        $data ['arrCorrectasDos'] = [
            '0' => 'Hueso' ,
            '1' => 'Globo',
            '2' => 'Gallo',
            '3' => 'Olla',
            '4' => 'Pirata',
            '5' => 'Diente',
            '6' => 'Cielo',
            '7' => 'Suelo',
            '8' => 'Hoja',
            '9' => 'Boniato',
            '10' => 'Pelado',
            '11' => 'Cobaya',
            '12' => 'Pelota',
            '13' => 'Boton',
            '14' => 'Martillo',
            '15' => 'Sirena',
            '16' => 'Leon',
            '17' => 'Nido',
            '18' => 'Gato',
            '19' => 'Tortuga',
            '20' => 'Mesa',
            '21' => 'Camion',
            '22' => 'Cartero',
            '23' => 'Bicicleta' ,
            '24' => 'Abeja',
            '25' => 'Manzana',
            '26' => 'Elefante',
            '27' => 'Ojo',
            '28' => 'Arco',
            '29' => 'Gota',
            '30' => 'Piano',
            '31' => 'Espejo',
            '32' => 'Caracol',
            '33' => 'Paleta',
            '34' => 'Borrador',
            '35' => 'Estrella',
            '36' => 'Luna',
            '37' => 'Mariposa',
            '38' => 'Sombrilla',
            '39' => 'Ardilla',
            '40' => 'Dado',
            '41' => 'Gigante',
            '42' => 'Hilo',
            '43' => 'Vaca',
            '44' => 'Cama',
            '45' => 'Sopa',
            '46' => 'Granja',
            '47' => 'Tortuga'
        ];
        $data ['arrFalsasUno'] = [
            '0'  => 'Queso',
            '1'  => 'Lobo',
            '2'  => 'Caballo',
            '3'  => 'Cebolla',
            '4'  => 'Pata',
            '5'  => 'Veinte',
            '6'  => 'Hielo',
            '7'  => 'Abuelo',
            '8'  => 'Floja',
            '9'  => 'Zapato',
            '10' => 'Tejado',
            '11' => 'Playa',
            '12' => 'Gaviota',
            '13' => 'Raton',
            '14' => 'Anillo',
            '15' => 'Ballena',
            '16' => 'Boton',
            '17' => 'Vestido',
            '18' => 'Pato',
            '19' => 'Lechuga',
            '20' => 'Fresa',
            '21' => 'Avion',
            '22' => 'Dinero',
            '23' => 'Galleta',
            '24' => 'Oveja',
            '25' => 'Campana',
            '26' => 'Guante',
            '27' => 'Rojo',
            '28' => 'Barco',
            '29' => 'Bota',
            '30' => 'Mano',
            '31' => 'Conejo',
            '32' => 'Sol',
            '33' => 'Maleta',
            '34' => 'Marcador',
            '35' => 'Botella',
            '36' => 'Cuna',
            '37' => 'Rosa',
            '38' => 'Bombilla',
            '39' => 'Silla',
            '40' => 'Helado',
            '41' => 'Elefante',
            '42' => 'Kilo',
            '43' => 'Maraca',
            '44' => 'Rama',
            '45' => 'Ropa',
            '46' => 'Naranja',
            '47' => 'Oruga'
        ];
        $data ['arrFalsasDos'] = [
            '0'  => 'Oruga',
            '1'  => 'Naranja',
            '2'  => 'Veinte',
            '3'  => 'Kilo',
            '4'  => 'Elefante',
            '5'  => 'Ropa',
            '6'  => 'Rama',
            '7'  => 'Maraca',
            '8'  => 'Helado',
            '9'  => 'Silla',
            '10' => 'Marcador',
            '11' => 'Sol',
            '12' => 'Conejo',
            '13' => 'Rosa',
            '14' => 'Maleta',
            '15' => 'Bombilla',
            '16' => 'Mano',
            '17' => 'Cuna',
            '18' => 'Bota',
            '19' => 'Avion',
            '20' => 'Dinero',
            '21' => 'Hielo',
            '22' => 'Pata',
            '23' => 'Lobo',
            '24' => 'Anillo',
            '25' => 'Rojo',
            '26' => 'Pato',
            '27' => 'Tejado',
            '28' => 'Oveja',
            '29' => 'Zapato',
            '30' => 'Floja',
            '31' => 'Boton',
            '32' => 'Mar',
            '33' => 'Foco',
            '34' => 'Ventana',
            '35' => 'Billete',
            '36' => 'Lago',
            '37' => 'Flor',
            '38' => 'Caldero',
            '39' => 'Marco',
            '40' => 'Puerta',
            '41' => 'Piscina',
            '42' => 'Parque',
            '43' => 'Cuadro',
            '44' => 'Luz',
            '45' => 'Caliente',
            '46' => 'Cielo',
            '47' => 'Columpio'
        ];
        $data ['arrSonidosCorrectasUno'] = [
            '0'  => 'queso',
            '1'  => 'lobo',
            '2'  => 'caballo',
            '3'  => 'cebolla',
            '4'  => 'pata',
            '5'  => 'veinte',
            '6'  => 'hielo',
            '7'  => 'abuelo',
            '8'  => 'floja',
            '9'  => 'zapato',
            '10' => 'tejado',
            '11' => 'playa',
            '12' => 'gaviota',
            '13' => 'raton',
            '14' => 'anillo',
            '15' => 'ballena',
            '16' => 'boton',
            '17' => 'vestido',
            '18' => 'pato',
            '19' => 'lechuga',
            '20' => 'fresa',
            '21' => 'avion',
            '22' => 'dinero',
            '23' => 'galleta',
            '24' => 'oveja',
            '25' => 'campana',
            '26' => 'guante',
            '27' => 'rojo',
            '28' => 'barco',
            '29' => 'bota',
            '30' => 'mano',
            '31' => 'conejo',
            '32' => 'sol',
            '33' => 'maleta',
            '34' => 'marcador',
            '35' => 'botella',
            '36' => 'cuna',
            '37' => 'rosa',
            '38' => 'bombilla',
            '39' => 'silla',
            '40' => 'helado',
            '41' => 'elefante',
            '42' => 'kilo',
            '43' => 'maraca',
            '44' => 'rama',
            '45' => 'ropa',
            '46' => 'naranja',
            '47' => 'oruga'
        ];
        $data ['arrSonidosCorrectasDos'] = [
            '0'  => 'hueso' ,
            '1'  => 'globo',
            '2'  => 'gallo',
            '3'  => 'olla',
            '4'  => 'pirata',
            '5'  => 'diente',
            '6'  => 'cielo',
            '7'  => 'suelo',
            '8'  => 'hoja',
            '9'  => 'boniato',
            '10' => 'pelado',
            '11' => 'cobaya',
            '12' => 'pelota',
            '13' => 'boton',
            '14' => 'martillo',
            '15' => 'sirena',
            '16' => 'leon',
            '17' => 'nido',
            '18' => 'gato',
            '19' => 'tortuga',
            '20' => 'mesa',
            '21' => 'camion',
            '22' => 'cartero',
            '23' => 'bicicleta' ,
            '24' => 'abeja',
            '25' => 'manzana',
            '26' => 'elefante',
            '27' => 'ojo',
            '28' => 'arco',
            '29' => 'gota',
            '30' => 'piano',
            '31' => 'espejo',
            '32' => 'caracol',
            '33' => 'paleta',
            '34' => 'borrador',
            '35' => 'estrella',
            '36' => 'luna',
            '37' => 'mariposa',
            '38' => 'sombrilla',
            '39' => 'ardilla',
            '40' => 'dado',
            '41' => 'gigante',
            '42' => 'hilo',
            '43' => 'vaca',
            '44' => 'cama',
            '45' => 'sopa',
            '46' => 'granja',
            '47' => 'tortuga'
        ];
        $data ['arrSonidosFalsasUno'] = [
            '0'  => 'queso',
            '1'  => 'lobo',
            '2'  => 'montaña',
            '3'  => 'cebolla',
            '4'  => 'pata',
            '5'  => 'veinte',
            '6'  => 'hielo',
            '7'  => 'abuelo',
            '8'  => 'floja',
            '9'  => 'zapato',
            '10' => 'niña',
            '11' => 'playa',
            '12' => 'gaviota',
            '13' => 'raton',
            '14' => 'anillo',
            '15' => 'ballena',
            '16' => 'boton',
            '17' => 'vestido',
            '18' => 'pato',
            '19' => 'lechuga',
            '20' => 'fresa',
            '21' => 'avion',
            '22' => 'dinero',
            '23' => 'galleta',
            '24' => 'oveja',
            '25' => 'campana',
            '26' => 'guante',
            '27' => 'rojo',
            '28' => 'barco',
            '29' => 'bota',
            '30' => 'mano',
            '31' => 'conejo',
            '32' => 'sol',
            '33' => 'maleta',
            '34' => 'marcador',
            '35' => 'botella',
            '36' => 'cuna',
            '37' => 'rosa',
            '38' => 'bombilla',
            '39' => 'silla',
            '40' => 'helado',
            '41' => 'elefante',
            '42' => 'kilo',
            '43' => 'maraca',
            '44' => 'rama',
            '45' => 'ropa',
            '46' => 'naranja',
            '47' => 'oruga'
        ];
        $data ['arrSonidosFalsasDos'] = [
            '0'  => 'oruga',
            '1'  => 'naranja',
            '2'  => 'veinte',
            '3'  => 'kilo',
            '4'  => 'elefante',
            '5'  => 'ropa',
            '6'  => 'rama',
            '7'  => 'maraca',
            '8'  => 'helado',
            '9'  => 'silla',
            '10' => 'marcador',
            '11' => 'sol',
            '12' => 'conejo',
            '13' => 'rosa',
            '14' => 'maleta',
            '15' => 'bombilla',
            '16' => 'mano',
            '17' => 'cuna',
            '18' => 'bota',
            '19' => 'avion',
            '20' => 'dinero',
            '21' => 'hielo',
            '22' => 'pata',
            '23' => 'lobo',
            '24' => 'anillo',
            '25' => 'rojo',
            '26' => 'pato',
            '27' => 'niña',
            '28' => 'oveja',
            '29' => 'zapato',
            '30' => 'floja',
            '31' => 'boton',
            '32' => 'mar',
            '33' => 'foco',
            '34' => 'ventana',
            '35' => 'billete',
            '36' => 'lago',
            '37' => 'flor',
            '38' => 'caldero',
            '39' => 'marco',
            '40' => 'puerta',
            '41' => 'piscina',
            '42' => 'parque',
            '43' => 'cuadro',
            '44' => 'luz',
            '45' => 'caliente',
            '46' => 'cielo',
            '47' => 'columpio'
        ];

        $this->smartyView('/templates/juegotres/body', $data);
    }
}
