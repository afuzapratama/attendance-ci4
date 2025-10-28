<?php
namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table         = 'settings';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'value', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    public function getVal(string $name, $default = null)
    {
        $row = $this->select('value')->where('name', $name)->first();
        return $row['value'] ?? $default;
    }

    public function setVal(string $name, $value): bool
    {
        $row = $this->where('name', $name)->first();
        if ($row) {
            return (bool) $this->update($row['id'], ['value' => $value]);
        }
        return $this->insert(['name' => $name, 'value' => $value]) !== false;
    }
}
