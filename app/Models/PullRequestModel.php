<?php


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

    public function obtenerTodosDelUsuario(int $id_usuario): array
    {
        // PRs de repos propios
        $propios = $this->db->table('pull_request pr')
            ->select('pr.*, u.nombre AS nombre_autor, ro.nombre AS rama_origen, rd.nombre AS rama_destino, rep.nombre AS nombre_repositorio')
            ->join('usuarios u',       'u.id_usuario = pr.id_usuario')
            ->join('ramas ro',         'ro.id_rama = pr.id_rama_origen')
            ->join('ramas rd',         'rd.id_rama = pr.id_rama_destino')
            ->join('repositorios rep', 'rep.id_repositorio = pr.id_repositorio')
            ->where('rep.id_usuario', $id_usuario)
            ->orderBy('pr.fecha_creacion', 'DESC')
            ->get()
            ->getResultArray();

        // PRs de repos donde es colaborador o revisor
        $colaborados = $this->db->table('pull_request pr')
            ->select('pr.*, u.nombre AS nombre_autor, ro.nombre AS rama_origen, rd.nombre AS rama_destino, rep.nombre AS nombre_repositorio')
            ->join('usuarios u',       'u.id_usuario = pr.id_usuario')
            ->join('ramas ro',         'ro.id_rama = pr.id_rama_origen')
            ->join('ramas rd',         'rd.id_rama = pr.id_rama_destino')
            ->join('repositorios rep', 'rep.id_repositorio = pr.id_repositorio')
            ->join('colaboradores c',  'c.id_repositorio = rep.id_repositorio')
            ->where('c.id_usuario', $id_usuario)
            ->orderBy('pr.fecha_creacion', 'DESC')
            ->get()
            ->getResultArray();

        // Combinar y eliminar duplicados por id_pull_request
        $todos = array_merge($propios, $colaborados);
        $unicos = [];
        $ids    = [];
        foreach ($todos as $pr) {
            if (!in_array($pr['id_pull_request'], $ids)) {
                $ids[]    = $pr['id_pull_request'];
                $unicos[] = $pr;
            }
        }

        return $unicos;
    }

    public function detectarConflicto(int $id_rama_origen, int $id_rama_destino): bool
    {
        $db = \Config\Database::connect();

        // Obtener la fecha de creación de la rama origen
        $rama_origen = $db->table('ramas')
                          ->where('id_rama', $id_rama_origen)
                          ->get()
                          ->getRowArray();

        if (!$rama_origen) return false;

        $fecha_creacion_rama = $rama_origen['fecha_creacion'] ?? null;

        // Si la rama no tiene fecha registrada, no podemos determinar conflicto
        if (empty($fecha_creacion_rama)) return false;

        // Commits en la rama ORIGEN (feature)
        $commits_origen = $db->table('commits')
            ->where('id_rama', $id_rama_origen)
            ->countAllResults();

        // Si la rama origen no tiene commits, no hay nada que fusionar → sin conflicto
        if ($commits_origen === 0) return false;

        // Commits en la rama DESTINO (main) hechos DESPUÉS de que se creó la rama origen
        // Usamos query directo para evitar problemas de formato con el query builder
        $query = $db->query(
            "SELECT COUNT(*) AS total FROM commits WHERE id_rama = ? AND fecha_creacion > ?",
            [$id_rama_destino, $fecha_creacion_rama]
        );
        $commits_nuevos_destino = (int) $query->getRow()->total;

        // CONFLICTO: la rama destino (main) tuvo cambios DESPUÉS de que se creó
        // la rama origen. Significa que main evolucionó mientras trabajabas en tu rama.
        return $commits_nuevos_destino > 0;
    }
}
