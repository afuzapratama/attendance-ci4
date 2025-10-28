<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use Config\Database;

class AddNotesAndYearColumns extends Migration
{
     public function up()
    {
        $db = Database::connect();

        // attendance_records: add note & file_path bila belum ada
        $fields = $db->getFieldNames('attendance_records');

        if (!in_array('note', $fields)) {
            $this->forge->addColumn('attendance_records', [
                'note' => ['type' => 'TEXT', 'null' => true, 'after' => 'status'],
            ]);
        }
        if (!in_array('file_path', $fields)) {
            $this->forge->addColumn('attendance_records', [
                'file_path' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'note'],
            ]);
        }

        // attendance_sessions: subject_id (NULL), academic_year_id (NOT NULL)
        $sessFields = $db->getFieldNames('attendance_sessions');

        if (!in_array('subject_id', $sessFields)) {
            $this->forge->addColumn('attendance_sessions', [
                'subject_id' => ['type' => 'INT', 'null' => true, 'after' => 'class_id'],
            ]);
        }
        if (!in_array('academic_year_id', $sessFields)) {
            $this->forge->addColumn('attendance_sessions', [
                'academic_year_id' => ['type' => 'INT', 'null' => false, 'after' => 'subject_id'],
            ]);
        }
    }

    public function down()
    {
        //
    }
}
