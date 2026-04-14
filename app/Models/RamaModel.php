<?php

/*
|==========================================================================
| ARCHIVO: app/Models/RamaModel.php
|==========================================================================
| ¿QUÉ HACE?
| Se comunica con la tabla 'ramas' de la base de datos.
|
| TABLA EN LA BD (según el diagrama):
|   ramas
|   ├── id_rama        (PK - llave primaria, auto-incremental)
|   ├── id_repositorio (FK - referencia a la tabla 'repositorios')
|   ├── nombre         varchar(250) → ej: 'main', 'feature/login'
|   ├── es_principal   tinyint → 1 si es la rama main, 0 si es feature
|   └── fecha_creacion datetime
|
| RELACIÓN CON OTRAS TABLAS:
|   Una rama pertenece a UN repositorio (FK: id_repositorio)
|   Un repositorio puede tener MUCHAS ramas
|
| CONEXIÓN EN EL SISTEMA:
|   BD (tabla: ramas)
|     ↑↓
|   RamaModel         ← este archivo
|     ↑↓ (lo usa)
|   RepositorioController → crea la rama 'main' automáticamente al crear un repo
|==========================================================================
*/

namespace App\Models;

use CodeIgniter\Model;

class RamaModel extends Model
{
    protected $table      = 'ramas';
    protected $primaryKey = 'id_rama';
    protected $returnType = 'array';

    /*
    | Columnas en las que se puede hacer INSERT o UPDATE
    */
    protected $allowedFields = [
        'id_repositorio',
        'nombre',
        'es_principal',  // 1 = rama principal (main), 0 = rama feature
        'fecha_creacion',
    ];

    protected $useTimestamps = false;
}
