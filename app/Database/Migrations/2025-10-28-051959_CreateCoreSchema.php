<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCoreSchema extends Migration
{
    public function up()
    {
        // ---------- academic_years ----------
        $this->forge->addField([
            'id'         => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'name'       => ['type'=>'VARCHAR','constraint'=>50],  // mis: 2025/2026
            'start_date' => ['type'=>'DATE','null'=>true],
            'end_date'   => ['type'=>'DATE','null'=>true],
            'is_active'  => ['type'=>'TINYINT','constraint'=>1,'default'=>0],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('academic_years', true);

        // ---------- settings ----------
        $this->forge->addField([
            'id'         => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'name'       => ['type'=>'VARCHAR','constraint'=>100],
            'value'      => ['type'=>'TEXT','null'=>true],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('settings', true);

        // ---------- classes ----------
        $this->forge->addField([
            'id'               => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'code'             => ['type'=>'VARCHAR','constraint'=>32,'null'=>true], // ex: XI-TKJ-1
            'name'             => ['type'=>'VARCHAR','constraint'=>100],
            'academic_year_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'created_at'       => ['type'=>'DATETIME','null'=>true],
            'updated_at'       => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code'); // optional—hapus jika tidak mau unique
        $this->forge->addKey('academic_year_id');
        $this->forge->createTable('classes', true);

        // ---------- subjects ----------
        $this->forge->addField([
            'id'         => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'name'       => ['type'=>'VARCHAR','constraint'=>100],
            'created_at' => ['type'=>'DATETIME','null'=>true],
            'updated_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('subjects', true);

        // ---------- students ----------
        $this->forge->addField([
            'id'               => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'name'             => ['type'=>'VARCHAR','constraint'=>150],
            'nis'              => ['type'=>'VARCHAR','constraint'=>50,'null'=>true],
            'class_id'         => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'academic_year_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'created_at'       => ['type'=>'DATETIME','null'=>true],
            'updated_at'       => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('class_id');
        $this->forge->addKey('academic_year_id');
        $this->forge->createTable('students', true);

        // ---------- class_subjects (pivot) ----------
        $this->forge->addField([
            'id'         => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'class_id'   => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'subject_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('class_id');
        $this->forge->addKey('subject_id');

        $this->forge->addUniqueKey(['class_id','subject_id']);

        $this->forge->createTable('class_subjects', true);

        // ---------- attendance_sessions ----------
        $this->forge->addField([
            'id'               => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'date'             => ['type'=>'DATE'],
            'class_id'         => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'subject_id'       => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'academic_year_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'created_at'       => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['date','class_id','subject_id']);
        $this->forge->createTable('attendance_sessions', true);

        // ---------- attendance_records ----------
        $this->forge->addField([
            'id'                    => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'attendance_session_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'student_id'            => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'status'                => ['type'=>'CHAR','constraint'=>1,'default'=>'H'], // H/I/S/A
            'created_at'            => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('attendance_session_id');
        $this->forge->addKey('student_id');
        $this->forge->addUniqueKey(['attendance_session_id','student_id']);
        $this->forge->createTable('attendance_records', true);
        
        // ---------- attendance_notes ----------
        $this->forge->addField([
            'id'                    => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'attendance_session_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'student_id'            => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'note'                  => ['type'=>'TEXT','null'=>true],
            'file_path'             => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_at'            => ['type'=>'DATETIME','null'=>true],
            'updated_at'            => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['attendance_session_id','student_id']);
        $this->forge->createTable('attendance_notes', true);
    }

    public function down()
    {
        // urutan dibalik untuk menghindari constraint
        $this->forge->dropTable('attendance_notes', true);
        $this->forge->dropTable('attendance_records', true);
        $this->forge->dropTable('attendance_sessions', true);
        $this->forge->dropTable('class_subjects', true);
        $this->forge->dropTable('students', true);
        $this->forge->dropTable('subjects', true);
        $this->forge->dropTable('classes', true);
        $this->forge->dropTable('settings', true);
        $this->forge->dropTable('academic_years', true);
    }
}
