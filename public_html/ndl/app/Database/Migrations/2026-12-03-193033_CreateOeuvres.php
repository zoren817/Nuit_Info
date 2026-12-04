<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOeuvres extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'slug'        => ['type' => 'VARCHAR', 'constraint' => 150, 'unique' => true],
            'titre'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'artiste'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'logo'        => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'nature'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'accroche'    => ['type' => 'TEXT', 'null' => true],
            'description' => ['type' => 'TEXT', 'null' => true],
            'image'       => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'images'      => ['type' => 'TEXT', 'null' => true],   // JSON
            'couleurs'    => ['type' => 'TEXT', 'null' => true],   // JSON
            'sports'      => ['type' => 'TEXT', 'null' => true],   // JSON
            'avantages'   => ['type' => 'TEXT', 'null' => true],   // JSON
            'prix'        => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'note'        => ['type' => 'DECIMAL', 'constraint' => '3,2', 'null' => true],
            'nb_avis'     => ['type' => 'INT', 'default' => 0],
            'co2'         => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('oeuvres');
    }

    public function down()
    {
        $this->forge->dropTable('oeuvres');
    }
}