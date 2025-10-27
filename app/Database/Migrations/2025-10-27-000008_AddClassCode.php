<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddClassCode extends Migration
{
    public function up()
    {
        $this->forge->addColumn('classes', [
            'code' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'name',
            ],
        ]);
        // generate default codes for existing rows
        $this->db->query('UPDATE classes SET code = CONCAT("KLS", LPAD(id, 3, "0")) WHERE code IS NULL');
        // add unique index
        $this->forge->addKey('code', false, true);
        $this->forge->processIndexes('classes');
    }
    public function down()
    {
        $this->forge->dropColumn('classes', 'code');
    }
}
