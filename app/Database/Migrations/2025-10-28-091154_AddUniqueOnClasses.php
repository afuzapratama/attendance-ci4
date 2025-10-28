<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUniqueOnClasses extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // unique (academic_year_id, name)
        $exists = $db->query("
          SELECT COUNT(*) c FROM information_schema.statistics
          WHERE table_schema = DATABASE()
            AND table_name = 'classes'
            AND index_name = 'uq_classes_year_name'
        ")->getRow()->c ?? 0;
        if (!$exists) {
            $db->query("ALTER TABLE classes
                ADD UNIQUE KEY uq_classes_year_name (academic_year_id, name)");
        }

        // unique (academic_year_id, code) — kalau kolom code dipakai
        $exists = $db->query("
          SELECT COUNT(*) c FROM information_schema.statistics
          WHERE table_schema = DATABASE()
            AND table_name = 'classes'
            AND index_name = 'uq_classes_year_code'
        ")->getRow()->c ?? 0;
        if (!$exists) {
            $db->query("ALTER TABLE classes
                ADD UNIQUE KEY uq_classes_year_code (academic_year_id, code)");
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();
        $db->query("ALTER TABLE classes DROP INDEX IF EXISTS uq_classes_year_name");
        $db->query("ALTER TABLE classes DROP INDEX IF EXISTS uq_classes_year_code");
    }
}
