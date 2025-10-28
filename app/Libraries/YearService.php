<?php
namespace App\Libraries;

use App\Models\SettingsModel;
use Config\Database;

class YearService
{
    public static function currentId(): ?int
    {
        try {
            $S  = new SettingsModel();
            $id = (int) $S->getVal('active_year_id', 0);
            if ($id) return $id;
        } catch (\Throwable $e) { /* fallback */ }

        $db = Database::connect();
        $row = $db->table('academic_years')->select('id')
                  ->where('is_active', 1)->orderBy('id','DESC')->get(1)->getRowArray();
        if ($row) return (int) $row['id'];

        $row = $db->table('academic_years')->select('id')
                  ->orderBy('id','DESC')->get(1)->getRowArray();
        return $row ? (int) $row['id'] : null;
    }
}
