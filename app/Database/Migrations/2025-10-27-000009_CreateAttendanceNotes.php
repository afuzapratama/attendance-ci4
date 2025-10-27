<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class CreateAttendanceNotes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'attendance_record_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'note' => ['type'=>'TEXT','null'=>true],
            'file_path' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['attendance_record_id']);
        $this->forge->addForeignKey('attendance_record_id', 'attendance_records', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('attendance_notes');
    }
    public function down()
    {
        $this->forge->dropTable('attendance_notes');
    }
}
