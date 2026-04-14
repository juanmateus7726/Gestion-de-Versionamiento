<?php

/*
|==========================================================================
| ARCHIVO: app/Models/CommitModel.php
|==========================================================================
| Se comunica con la tabla 'commits' de la base de datos.
|
| TABLA:
|   commits
|   ├── id_commit      (PK)
|   ├── id_rama        (FK → ramas)
|   ├── id_usuario     (FK → usuarios)
|   ├── mensaje        varchar(250)
|   ├── hash_unico     varchar(250) → SHA-1 simulado
|   └── fecha_creacion datetime
|
| CONEXIÓN EN EL SISTEMA:
|   BD (tabla: commits)
|     ↑↓
|   CommitModel       ← este archivo
|     ↑↓
|   CommitController
|==========================================================================
*/

namespace App\Models;

use CodeIgniter\Model;

class CommitModel extends Model
{
    protected $table      = 'commits';
    protected $primaryKey = 'id_commit';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_rama',
        'id_usuario',
        'mensaje',
        'hash_unico',
        'fecha_creacion',
    ];

    protected $useTimestamps = false;

    /*
    |==========================================================================
    | generarHash()
    |==========================================================================
    | Simula la generación de un hash SHA-1 como lo hace Git real.
    | Combina el mensaje + id_usuario + timestamp para que sea único.
    |
    | RETORNA: string de 40 caracteres hexadecimales (SHA-1)
    |==========================================================================
    */
    public static function generarHash(string $mensaje, int $id_usuario): string
    {
        // sha1() genera un hash de 40 caracteres igual que Git
        return sha1($mensaje . $id_usuario . microtime(true) . random_int(1000, 9999));
    }

    /*
    |==========================================================================
    | obtenerPorRama($id_rama)
    |==========================================================================
    | Devuelve todos los commits de una rama con el nombre del usuario.
    | Hace un JOIN con la tabla usuarios para mostrar el nombre del autor.
    |==========================================================================
    */
    public function obtenerPorRama(int $id_rama): array
    {
        return $this->db->table('commits c')
            ->select('c.*, u.nombre AS nombre_autor')
            ->join('usuarios u', 'u.id_usuario = c.id_usuario')
            ->where('c.id_rama', $id_rama)
            ->orderBy('c.fecha_creacion', 'DESC')
            ->get()
            ->getResultArray();
    }

    /*
    |==========================================================================
    | contarPorRama($id_rama)
    |==========================================================================
    | Cuenta cuántos commits tiene una rama (para mostrar en la vista).
    |==========================================================================
    */
    public function contarPorRama(int $id_rama): int
    {
        return $this->where('id_rama', $id_rama)->countAllResults();
    }
}
