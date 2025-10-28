<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    public function run()
    {
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $y  = (int) date('Y');
        $yy = $y + 1;
        $name = "{$y}/{$yy}";

        // buat tahun ajaran aktif
        $db->table('academic_years')->insert([
            'name'       => $name,
            'start_date' => "{$y}-07-01",
            'end_date'   => "{$yy}-06-30",
            'is_active'  => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $yearId = (int) $db->insertID();

        // set setting active_year_id
        // upsert sederhana
        $exist = $db->table('settings')->select('id')->where('name','active_year_id')->get()->getRowArray();
        if ($exist) {
            $db->table('settings')->where('id',$exist['id'])->update([
                'value'      => (string) $yearId,
                'updated_at' => $now,
            ]);
        } else {
            $db->table('settings')->insert([
                'name'       => 'active_year_id',
                'value'      => (string) $yearId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
