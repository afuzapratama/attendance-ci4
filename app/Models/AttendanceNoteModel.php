<?php
namespace App\Models;
use CodeIgniter\Model;
class AttendanceNoteModel extends Model
{
    protected $table = 'attendance_notes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['attendance_record_id', 'note', 'file_path', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
}
