<?php
namespace App\Models;
use CodeIgniter\Model;
class ClassModel extends Model
{
    protected $table = 'classes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'code', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    protected $validationRules = [
        'name' => 'required|min_length[2]',
        'code' => 'permit_empty|alpha_numeric_punct|max_length[50]|is_unique[classes.code,id,{id}]',
    ];
}
