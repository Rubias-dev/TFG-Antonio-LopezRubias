<?php

namespace App\Models;

use CodeIgniter\Model;

class GestionModel extends Model{

    protected $table      = 'gestion';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = true;

    protected $allowedFields = ['puntuacion', 'tiempo'];

}