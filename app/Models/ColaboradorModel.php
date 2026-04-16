<?php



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


    public function esColaborador(int $id_usuario, int $id_repositorio): bool
    {
        return $this->where('id_usuario', $id_usuario)
                    ->where('id_repositorio', $id_repositorio)
                    ->countAllResults() > 0;
    }

    public function obtenerRolEnRepo(int $id_usuario, int $id_repositorio): ?string
{
    $registro = $this->where('id_usuario', $id_usuario)
                     ->where('id_repositorio', $id_repositorio)
                     ->first();
    return $registro ? $registro['permisos'] : null;
}

}
