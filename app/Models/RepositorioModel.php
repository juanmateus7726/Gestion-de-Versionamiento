<?php

namespace App\Models;

use CodeIgniter\Model;

class RepositorioModel extends Model
{

    protected $table = 'repositorios';


    protected $primaryKey = 'id_repositorio';

    protected $returnType = 'array';


    protected $allowedFields = [
        'id_usuario',
        'nombre',
        'descripcion',
        'visibilidad',      // ← sin espacio al inicio (bug corregido)
        'fecha_creacion',
    ];


    protected $useTimestamps = false;

    public function obtenerTodosAccesibles(int $id_usuario): array
{
    // Repos propios
    $propios = $this->where('id_usuario', $id_usuario)
                    ->findAll();

    // Repos donde es colaborador
    $colaboraciones = $this->db->table('repositorios r')
        ->select('r.*')
        ->join('colaboradores c', 'c.id_repositorio = r.id_repositorio')
        ->where('c.id_usuario', $id_usuario)
        ->get()
        ->getResultArray();

    return array_merge($propios, $colaboraciones);
}

}
