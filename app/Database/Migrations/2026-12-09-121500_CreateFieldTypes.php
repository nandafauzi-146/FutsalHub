<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFieldTypes extends Migration // @phpstan-ignore-line
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('field_types', true);

        $existingTypes = $this->db->table('fields')
            ->select('type')
            ->distinct()
            ->where('type !=', '')
            ->get()
            ->getResultArray();
        $now = date('Y-m-d H:i:s');
        $rows = array_map(static fn(array $row): array => [
            'name' => trim($row['type']),
            'created_at' => $now,
            'updated_at' => $now,
        ], $existingTypes);

        if ($rows !== []) {
            $this->db->table('field_types')->insertBatch($rows);
        }
    }

    public function down(): void
    {
        $this->forge->dropTable('field_types', true);
    }
}