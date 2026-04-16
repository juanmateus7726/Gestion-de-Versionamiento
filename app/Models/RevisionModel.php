<?php

namespace App\Models;

use CodeIgniter\Model;

class RevisionModel extends Model
{
    protected $table      = 'pr_revisiones';
    protected $primaryKey = 'id_revision';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_pull_request',
        'id_usuario',
        'decision',
        'comentario',
        'fecha',
    ];

    protected $useTimestamps = false;

    public function obtenerPorPR(int $id_pull_request): array
    {
        return $this->db->table('pr_revisiones r')
            ->select('r.*, u.nombre AS nombre_revisor')
            ->join('usuarios u', 'u.id_usuario = r.id_usuario')
            ->where('r.id_pull_request', $id_pull_request)
            ->orderBy('r.fecha', 'DESC')
            ->get()
            ->getResultArray();
    }
}
