<?php

/*
|==========================================================================
| ARCHIVO: app/Models/PullRequestModel.php
|==========================================================================
| Se comunica con la tabla 'pull_requests' de la base de datos.
|
| ESTADOS POSIBLES (campo 'estado'):
|   'abierto'   → recién creado, esperando revisión
|   'aprobado'  → revisado y aprobado, listo para fusionar
|   'rechazado' → revisado y rechazado
|   'fusionado' → las ramas fueron fusionadas
|   'conflicto' → se detectaron conflictos al intentar fusionar
|
| CONEXIÓN EN EL SISTEMA:
|   BD (tabla: pull_requests)
|     ↑↓
|   PullRequestModel   ← este archivo
|     ↑↓
|   PullRequestController
|==========================================================================
*/

namespace App\Models;

use CodeIgniter\Model;

class PullRequestModel extends Model
{
    protected $table      = 'pull_request'; // nombre singular según el ER del proyecto
    protected $primaryKey = 'id_pull_request';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_repositorio',
        'id_usuario',
        'id_rama_origen',
        'id_rama_destino',
        'titulo',
        'descripcion',
        'estado',
        'fecha_creacion',
    ];

    protected $useTimestamps = false;

    /*
    |==========================================================================
    | obtenerConDetalles($id_repositorio)
    |==========================================================================
    | Lista los PRs de un repositorio con nombres de ramas y del autor.
    | Hace JOINs para traer info legible en vez de solo IDs.
    |==========================================================================
    */
    public function obtenerConDetalles(int $id_repositorio): array
    {
        return $this->db->table('pull_request pr')
            ->select('pr.*, u.nombre AS nombre_autor, ro.nombre AS rama_origen, rd.nombre AS rama_destino')
            ->join('usuarios u',      'u.id_usuario = pr.id_usuario')
            ->join('ramas ro',        'ro.id_rama = pr.id_rama_origen')
            ->join('ramas rd',        'rd.id_rama = pr.id_rama_destino')
            ->where('pr.id_repositorio', $id_repositorio)
            ->orderBy('pr.fecha_creacion', 'DESC')
            ->get()
            ->getResultArray();
    }

    /*
    |==========================================================================
    | obtenerUnoConDetalles($id)
    |==========================================================================
    | Devuelve UN pull request con todos sus datos relacionados.
    |==========================================================================
    */
    public function obtenerUnoConDetalles(int $id): ?array
    {
        $result = $this->db->table('pull_request pr')
            ->select('pr.*, u.nombre AS nombre_autor, ro.nombre AS rama_origen, rd.nombre AS rama_destino')
            ->join('usuarios u', 'u.id_usuario = pr.id_usuario')
            ->join('ramas ro',   'ro.id_rama = pr.id_rama_origen')
            ->join('ramas rd',   'rd.id_rama = pr.id_rama_destino')
            ->where('pr.id_pull_request', $id)
            ->get()
            ->getRowArray();

        return $result ?: null;
    }

    /*
    |==========================================================================
    | detectarConflicto($id_rama_origen, $id_rama_destino)
    |==========================================================================
    | Simula la detección de conflictos (RF-09).
    |
    | LÓGICA:
    | Hay conflicto si AMBAS ramas tienen commits registrados.
    | Esto simula el escenario donde ambas ramas evolucionaron
    | de forma independiente y podrían tener cambios incompatibles.
    |
    | RETORNA: true si hay conflicto, false si no
    |==========================================================================
    */
    /*
    |==========================================================================
    | obtenerTodosDelUsuario($id_usuario)
    |==========================================================================
    | Lista todos los PRs de todos los repositorios del usuario.
    |==========================================================================
    */
    public function obtenerTodosDelUsuario(int $id_usuario): array
    {
        return $this->db->table('pull_request pr')
            ->select('pr.*, u.nombre AS nombre_autor, ro.nombre AS rama_origen, rd.nombre AS rama_destino, rep.nombre AS nombre_repositorio')
            ->join('usuarios u',      'u.id_usuario = pr.id_usuario')
            ->join('ramas ro',        'ro.id_rama = pr.id_rama_origen')
            ->join('ramas rd',        'rd.id_rama = pr.id_rama_destino')
            ->join('repositorios rep','rep.id_repositorio = pr.id_repositorio')
            ->where('rep.id_usuario', $id_usuario)
            ->orderBy('pr.fecha_creacion', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function detectarConflicto(int $id_rama_origen, int $id_rama_destino): bool
    {
        $db = \Config\Database::connect();

        $commits_origen  = $db->table('commits')->where('id_rama', $id_rama_origen)->countAllResults();
        $commits_destino = $db->table('commits')->where('id_rama', $id_rama_destino)->countAllResults();

        // Hay conflicto cuando ambas ramas tienen commits
        // (ambas "evolucionaron" de forma independiente)
        return $commits_origen > 0 && $commits_destino > 0;
    }
}
