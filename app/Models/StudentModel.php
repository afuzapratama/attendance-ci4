<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'nis', 'class_id', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}
