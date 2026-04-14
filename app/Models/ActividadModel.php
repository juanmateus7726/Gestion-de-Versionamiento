<?php

/*
|==========================================================================
| ARCHIVO: app/Models/ActividadModel.php
|==========================================================================
| Registra el historial de todas las acciones del sistema (RF-07).
|
| USO:
|   $actividadModel = new ActividadModel();
|   $actividadModel->registrar('Creó el repositorio "mi-repo"', 'repositorio', $id);
|
| TABLA:
|   actividades
|   ├── id_actividad (PK)
|   ├── id_usuario   (FK → usuarios)
|   ├── accion       varchar(250) → texto descriptivo
|   ├── modulo       varchar(100) → 'repositorio','rama','commit','pull_request'
|   ├── id_registro  int → ID del recurso afectado
|   └── fecha        datetime
|==========================================================================
*/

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

    /*
    |==========================================================================
    | registrar($accion, $modulo, $id_registro)
    |==========================================================================
    | Método de conveniencia para registrar una actividad.
    | Lee el id_usuario automáticamente de la sesión activa.
    |
    | EJEMPLO DE USO:
    |   $actividadModel->registrar(
    |       'Creó el repositorio "proyecto-web"',
    |       'repositorio',
    |       5
    |   );
    |==========================================================================
    */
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

    /*
    |==========================================================================
    | obtenerPorUsuario($id_usuario, $limite)
    |==========================================================================
    | Devuelve las últimas N actividades de un usuario.
    |==========================================================================
    */
    public function obtenerPorUsuario(int $id_usuario, int $limite = 20): array
    {
        return $this->where('id_usuario', $id_usuario)
                    ->orderBy('fecha', 'DESC')
                    ->findAll($limite);
    }

    /*
    |==========================================================================
    | obtenerRecientes($limite)
    |==========================================================================
    | Devuelve las últimas N actividades del sistema (todos los usuarios).
    | Incluye el nombre del usuario via JOIN.
    |==========================================================================
    */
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
