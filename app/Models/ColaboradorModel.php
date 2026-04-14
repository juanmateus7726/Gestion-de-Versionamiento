<?php

/*
|==========================================================================
| ARCHIVO: app/Models/ColaboradorModel.php
|==========================================================================
| Se comunica con la tabla 'colaboradores' (RF-08).
| Permite asignar usuarios como colaboradores de un repositorio
| con un nivel de permisos (lectura, escritura, admin).
|
| TABLA:
|   colaboradores
|   ├── id_colaborador (PK)
|   ├── id_usuario     (FK → usuarios)
|   ├── id_repositorio (FK → repositorios)
|   ├── permisos       'lectura' | 'escritura' | 'admin'
|   └── fecha_ingreso  datetime
|==========================================================================
*/

namespace App\Models;

use CodeIgniter\Model;

class ColaboradorModel extends Model
{
    protected $table      = 'colaboradores';
    protected $primaryKey = 'id_colaborador';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_usuario',
        'id_repositorio',
        'permisos',
        'fecha_ingreso',
    ];

    protected $useTimestamps = false;

    /*
    |==========================================================================
    | obtenerPorRepositorio($id_repositorio)
    |==========================================================================
    | Lista todos los colaboradores de un repositorio con su nombre y correo.
    |==========================================================================
    */
    public function obtenerPorRepositorio(int $id_repositorio): array
    {
        return $this->db->table('colaboradores c')
            ->select('c.*, u.nombre, u.correo')
            ->join('usuarios u', 'u.id_usuario = c.id_usuario')
            ->where('c.id_repositorio', $id_repositorio)
            ->orderBy('c.fecha_ingreso', 'ASC')
            ->get()
            ->getResultArray();
    }

    /*
    |==========================================================================
    | esColaborador($id_usuario, $id_repositorio)
    |==========================================================================
    | Verifica si un usuario ya es colaborador del repositorio.
    | RETORNA: true si ya existe, false si no
    |==========================================================================
    */
    public function esColaborador(int $id_usuario, int $id_repositorio): bool
    {
        return $this->where('id_usuario', $id_usuario)
                    ->where('id_repositorio', $id_repositorio)
                    ->countAllResults() > 0;
    }
}
