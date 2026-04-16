<?php


namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{

    protected $table = 'usuarios';


    protected $primaryKey = 'id_usuario';


    protected $returnType = 'array';

    protected $allowedFields = [
        'nombre',
        'correo',
        'contrasena',
        'rol',
        'estado',
        'fecha_registro',
    ];

    protected $useTimestamps = false;

    public function buscarPorCorreo(string $correo): ?array
    {
        // where('correo', $correo) → agrega: WHERE correo = '$correo'
        // first() → ejecuta el SELECT y devuelve solo la primera fila
        return $this->where('correo', $correo)->first();
    }
}
