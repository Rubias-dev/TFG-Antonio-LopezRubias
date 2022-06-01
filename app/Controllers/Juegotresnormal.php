<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Juegotresnormal extends BaseController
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

        if(isset($_SESSION['usuario'])){
            $this->smartyView('/templates/juegotres/normal/body', $data);
        }else{
            throw PageNotFoundException::forPageNotFound();
        }
        
    }
}
