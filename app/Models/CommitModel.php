<?php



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

    public static function generarHash(string $mensaje, int $id_usuario): string
    {
        // sha1() genera un hash de 40 caracteres igual que Git
        return sha1($mensaje . $id_usuario . microtime(true) . random_int(1000, 9999));
    }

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

    public function contarPorRama(int $id_rama): int
    {
        return $this->where('id_rama', $id_rama)->countAllResults();
    }
}
