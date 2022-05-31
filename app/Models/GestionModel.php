<?php

namespace App\Models;

use CodeIgniter\Model;

class GestionModel extends Model{

    protected $table      = 'administracion';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['ad_usuario', 'ad_juego', 'ad_dificultad', 'ad_aciertos', 'ad_fallos', 'ad_puntuacion', 'ad_fecha'];

}