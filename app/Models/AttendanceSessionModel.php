<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceSessionModel extends Model
{
    protected $table = 'attendance_sessions';
    protected $primaryKey = 'id';
    protected $allowedFields = ['date', 'class_id', 'subject_id', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}
