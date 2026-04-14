<?php

/*
|==========================================================================
| MIGRACIÓN: CreateActividadesTable
|==========================================================================
| Crea la tabla 'actividades' para el historial de acciones (RF-07).
| No está en el diagrama ER original pero es requerida por los
| requerimientos funcionales del documento de análisis.
|
| TABLA:
|   actividades
|   ├── id_actividad    (PK auto-incremental)
|   ├── id_usuario      (FK → usuarios.id_usuario)
|   ├── accion          varchar(250) → descripción de la acción realizada
|   ├── modulo          varchar(100) → 'repositorio', 'rama', 'commit', 'pull_request'
|   ├── id_registro     int → ID del recurso afectado (repo, rama, commit, etc.)
|   └── fecha           datetime
|==========================================================================
*/

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateActividadesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_actividad' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_usuario' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'accion' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
            ],
            'modulo' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'id_registro' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'fecha' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addPrimaryKey('id_actividad');
        $this->forge->addKey('id_usuario');

        $this->forge->createTable('actividades', true); // true = IF NOT EXISTS
    }

    public function down(): void
    {
        $this->forge->dropTable('actividades', true);
    }
}
