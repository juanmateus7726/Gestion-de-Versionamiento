<?php

/*
|==========================================================================
| ARCHIVO: app/Models/UsuarioModel.php
|==========================================================================
| ¿QUÉ HACE?
| Se comunica con la tabla 'usuarios' en la base de datos.
| Permite buscar, insertar y actualizar usuarios sin escribir SQL directo.
|
| TABLA EN LA BD:
|   usuarios
|   ├── id_usuario    (PK - auto-incremental)
|   ├── nombre        varchar(250)
|   ├── correo        varchar(150) → único por usuario
|   ├── contrasena    varchar(250)
|   ├── rol           varchar(100) → 'admin' o 'usuario'
|   └── fecha_registro datetime
|
| CONEXIÓN EN EL SISTEMA:
|   BD (tabla: usuarios)
|     ↑↓
|   UsuarioModel     ← este archivo
|     ↑↓ (lo usa)
|   AuthController   → para verificar credenciales en el login
|==========================================================================
*/

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    /*
    | Tabla en la BD que maneja este Model
    */
    protected $table = 'usuarios';

    /*
    | Columna que identifica de forma ÚNICA cada usuario (llave primaria)
    */
    protected $primaryKey = 'id_usuario';

    /*
    | 'array' → los datos se devuelven como arreglo PHP:
    |   $usuario['nombre'], $usuario['correo'], etc.
    */
    protected $returnType = 'array';

    /*
    | Columnas donde se puede hacer INSERT o UPDATE.
    | 'id_usuario' no está porque la BD lo genera automáticamente.
    */
    protected $allowedFields = [
        'nombre',
        'correo',
        'contrasena',
        'rol',
        'estado',
        'fecha_registro',
    ];

    protected $useTimestamps = false;

    /*
    |==========================================================================
    | buscarPorCorreo($correo)
    |==========================================================================
    | ¿QUÉ HACE?
    |   Busca un usuario en la BD por su correo electrónico.
    |
    | SQL GENERADO:
    |   SELECT * FROM usuarios WHERE correo = '$correo' LIMIT 1
    |
    | ¿DÓNDE SE USA?
    |   AuthController::login() para verificar si el correo existe
    |   antes de comparar la contraseña.
    |
    | RETORNA:
    |   array|null → datos del usuario como arreglo, o NULL si no existe
    |==========================================================================
    */
    public function buscarPorCorreo(string $correo): ?array
    {
        // where('correo', $correo) → agrega: WHERE correo = '$correo'
        // first() → ejecuta el SELECT y devuelve solo la primera fila
        return $this->where('correo', $correo)->first();
    }
}
