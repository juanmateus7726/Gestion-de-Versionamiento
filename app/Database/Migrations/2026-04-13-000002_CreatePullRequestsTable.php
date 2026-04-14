<?php

/*
|==========================================================================
| MIGRACIÓN: CreatePullRequestsTable
|==========================================================================
| Crea la tabla 'pull_requests' según el diagrama ER del proyecto.
|
| TABLA:
|   pull_requests
|   ├── id_pull_request  (PK auto-incremental)
|   ├── id_repositorio   (FK → repositorios.id_repositorio)
|   ├── id_usuario       (FK → usuarios.id_usuario — quien abre el PR)
|   ├── id_rama_origen   (FK → ramas.id_rama — rama feature)
|   ├── id_rama_destino  (FK → ramas.id_rama — rama main)
|   ├── titulo           varchar(250)
|   ├── descripcion      varchar(250)
|   ├── estado           varchar(50) → 'abierto','aprobado','rechazado','fusionado','conflicto'
|   ├── tiene_conflicto  tinyint → 1 si hay conflicto detectado, 0 si no
|   └── fecha_creacion   datetime
|==========================================================================
*/

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePullRequestsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id_pull_request' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_repositorio' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_usuario' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_rama_origen' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'id_rama_destino' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'titulo' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
            ],
            'descripcion' => [
                'type'       => 'VARCHAR',
                'constraint' => 250,
                'null'       => true,
            ],
            'estado' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'abierto',
            ],
            'tiene_conflicto' => [
                'type'    => 'TINYINT',
                'default' => 0,
            ],
            'fecha_creacion' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addPrimaryKey('id_pull_request');

        // Índices para rendimiento en las consultas frecuentes
        $this->forge->addKey('id_repositorio');
        $this->forge->addKey('id_usuario');
        $this->forge->addKey('id_rama_origen');
        $this->forge->addKey('id_rama_destino');

        $this->forge->createTable('pull_request', true); // nombre singular, igual al ER
    }

    public function down(): void
    {
        $this->forge->dropTable('pull_request', true);
    }
}
