<?php

/*
|==========================================================================
| ARCHIVO: app/Models/RepositorioModel.php
|==========================================================================
| ¿QUÉ HACE?
| Se comunica con la tabla 'repositorios' de la base de datos.
| Permite hacer consultas (buscar, insertar, actualizar, eliminar)
| sin escribir SQL directamente.
|
| TABLA EN LA BD (según el diagrama):
|   repositorios
|   ├── id_repositorio (PK - llave primaria, auto-incremental)
|   ├── id_usuario     (FK - referencia a la tabla 'usuarios')
|   ├── nombre         varchar(250)
|   ├── descripcion    varchar(250)
|   ├── visibilidad    varchar(250) → 'public' o 'private'
|   └── fecha_creacion datetime
|
| CONEXIÓN EN EL SISTEMA:
|   BD (tabla: repositorios)
|     ↑↓ (INSERT / SELECT / DELETE)
|   RepositorioModel  ← este archivo
|     ↑↓ (lo usa)
|   RepositorioController
|==========================================================================
*/

namespace App\Models;

use CodeIgniter\Model;

class RepositorioModel extends Model
{
    /*
    | Nombre de la tabla en la BD que maneja este Model
    */
    protected $table = 'repositorios';

    /*
    | Columna que identifica de forma ÚNICA cada repositorio (PK)
    */
    protected $primaryKey = 'id_repositorio';

    /*
    | 'array' → los datos se devuelven como arreglo PHP
    |   Acceso: $repo['nombre'], $repo['visibilidad'], etc.
    */
    protected $returnType = 'array';

    /*
    | Columnas en las que se puede hacer INSERT o UPDATE.
    | CORRECCIÓN: se eliminó el espacio que había antes de 'visibilidad'
    | (el espacio causaba que el campo no se guardara correctamente en la BD)
    */
    protected $allowedFields = [
        'id_usuario',
        'nombre',
        'descripcion',
        'visibilidad',      // ← sin espacio al inicio (bug corregido)
        'fecha_creacion',
    ];

    /*
    | false → nosotros manejamos 'fecha_creacion' manualmente con date()
    */
    protected $useTimestamps = false;
}
