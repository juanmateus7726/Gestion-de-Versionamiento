<?php

/*
|==========================================================================
| MIGRACIÓN: CreateCommitsTable
|==========================================================================
| Crea la tabla 'commits' según el diagrama ER del proyecto.
|
| TABLA:
|   commits
|   ├── id_commit     (PK auto-incremental)
|   ├── id_rama       (FK → ramas.id_rama)
|   ├── id_usuario    (FK → usuarios.id_usuario)
|   ├── mensaje       varchar(250)
|   ├── hash_unico    varchar(250) → SHA-1 simulado generado por PHP
|   └── fecha_creacion datetime
|==========================================================================
*/

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCommitsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_commit' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_rama' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_usuario' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'mensaje' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
            ],
            'hash_unico' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
            ],
            'fecha_creacion' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addPrimaryKey('id_commit');
        $this->forge->addForeignKey('id_rama',    'ramas',    'id_rama',    'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_usuario', 'usuarios', 'id_usuario', 'CASCADE', 'CASCADE');

        $this->forge->createTable('commits', true); // true = IF NOT EXISTS
    }

    public function down(): void
    {
        $this->forge->dropTable('commits', true);
    }
}
