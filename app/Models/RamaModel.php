<?php


namespace App\Models;

use CodeIgniter\Model;

class RamaModel extends Model
{
    protected $table      = 'ramas';
    protected $primaryKey = 'id_rama';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_repositorio',
        'nombre',
        'es_principal',  // 1 = rama principal (main), 0 = rama feature
        'fecha_creacion',
    ];

    protected $useTimestamps = false;
}
