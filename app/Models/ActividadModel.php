<?php



namespace App\Models;

use CodeIgniter\Model;

class ActividadModel extends Model
{
    protected $table      = 'actividades';
    protected $primaryKey = 'id_actividad';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_usuario',
        'accion',
        'modulo',
        'id_registro',
        'fecha',
    ];

    protected $useTimestamps = false;


    public function registrar(string $accion, string $modulo, ?int $id_registro = null): void
    {
        $this->insert([
            'id_usuario'  => session()->get('id_usuario'),
            'accion'      => $accion,
            'modulo'      => $modulo,
            'id_registro' => $id_registro,
            'fecha'       => date('Y-m-d H:i:s'),
        ]);
    }


    public function obtenerPorUsuario(int $id_usuario, int $limite = 20): array
    {
        return $this->where('id_usuario', $id_usuario)
                    ->orderBy('fecha', 'DESC')
                    ->findAll($limite);
    }


    public function obtenerRecientes(int $limite = 10): array
    {
        return $this->db->table('actividades a')
            ->select('a.*, u.nombre AS nombre_usuario')
            ->join('usuarios u', 'u.id_usuario = a.id_usuario')
            ->orderBy('a.fecha', 'DESC')
            ->limit($limite)
            ->get()
            ->getResultArray();
    }
}
