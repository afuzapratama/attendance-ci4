<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUpdatedAtAttendance extends Migration
{
    public function up()
    {
        $db    = \Config\Database::connect();
        $forge = \Config\Database::forge();

        if (!$db->fieldExists('updated_at', 'attendance_records')) {
            $forge->addColumn('attendance_records', [
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
        }
        if (!$db->fieldExists('updated_at', 'attendance_sessions')) {
            $forge->addColumn('attendance_sessions', [
                'updated_at' => ['type' => 'DATETIME', 'null' => true],
            ]);
        }
    }

    public function down()
    {
        $db    = \Config\Database::connect();
        $forge = \Config\Database::forge();

        if ($db->fieldExists('updated_at', 'attendance_records')) {
            $forge->dropColumn('attendance_records', 'updated_at');
        }
        if ($db->fieldExists('updated_at', 'attendance_sessions')) {
            $forge->dropColumn('attendance_sessions', 'updated_at');
        }
    }
}
