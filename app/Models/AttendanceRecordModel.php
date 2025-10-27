<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceRecordModel extends Model
{
    protected $table = 'attendance_records';
    protected $primaryKey = 'id';
    protected $allowedFields = ['attendance_session_id', 'student_id', 'status', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}
