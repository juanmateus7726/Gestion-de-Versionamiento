<?php

/*
|==========================================================================
| MIGRACIÓN: CreateColaboradoresTable
|==========================================================================
| Crea la tabla 'colaboradores' según el diagrama ER.
| Permite asignar colaboradores a repositorios (RF-08).
|
| TABLA:
|   colaboradores
|   ├── id_colaborador  (PK auto-incremental)
|   ├── id_usuario      (FK → usuarios.id_usuario)
|   ├── id_repositorio  (FK → repositorios.id_repositorio)
|   ├── permisos        varchar(50) → 'lectura', 'escritura', 'admin'
|   └── fecha_ingreso   datetime
|==========================================================================
*/

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateColaboradoresTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_colaborador' => [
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
            'id_repositorio' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'permisos' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'lectura',
            ],
            'fecha_ingreso' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addPrimaryKey('id_colaborador');
        $this->forge->addKey('id_usuario');
        $this->forge->addKey('id_repositorio');

        $this->forge->createTable('colaboradores', true); // true = IF NOT EXISTS
    }

    public function down(): void
    {
        $this->forge->dropTable('colaboradores', true);
    }
}
