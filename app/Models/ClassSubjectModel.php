<?php

namespace App\Models;

use CodeIgniter\Model;

class ClassSubjectModel extends Model
{
    protected $table = 'class_subjects';
    protected $primaryKey = 'id';
    protected $allowedFields = ['class_id', 'subject_id'];

    public function getMap()
    {
        $rows = $this->findAll();
        $map = [];
        foreach ($rows as $r) {
            $map[$r['class_id']][] = $r['subject_id'];
        }
        return $map;
    }
}
