<?php
namespace App\Controllers;
use App\Models\SubjectModel;
use App\Models\ClassModel;
use App\Models\ClassSubjectModel;

class SubjectsController extends BaseController
{
    public function index()
    {
        $subModel = new SubjectModel();
        $classModel = new ClassModel();
        $pivot = new ClassSubjectModel();

        $subjects = $subModel->orderBy('name','asc')->findAll();
        $classMap = [];
        foreach ($subjects as $s) {
            $pairs = $pivot->where('subject_id',$s['id'])->findAll();
            $ids = array_map(fn($p)=>$p['class_id'], $pairs);
            $names = [];
            if ($ids) {
                $rows = $classModel->whereIn('id',$ids)->findAll();
                foreach ($rows as $r) { $names[] = $r['name']; }
            }
            $classMap[$s['id']] = $names;
        }
        return view('subjects/index', [
            'subjects' => $subjects,
            'classes' => $classModel->orderBy('name','asc')->findAll(),
            'classMap' => $classMap,
        ]);
    }

    public function ajaxStore()
    {
        $name = $this->request->getPost('name');
        $classIds = $this->request->getPost('class_ids') ?? [];
        if (!is_array($classIds)) $classIds = [$classIds];

        $subModel = new SubjectModel();
        $pivot = new ClassSubjectModel();

        $sid = $subModel->insert(['name'=>$name]);
        foreach ($classIds as $cid) {
            if ($cid) $pivot->insert(['class_id'=>(int)$cid, 'subject_id'=>$sid]);
        }
        return $this->response->setJSON(['ok'=>true,'id'=>$sid]);
    }

    public function ajaxUpdate($id)
    {
        $name = $this->request->getPost('name');
        $classIds = $this->request->getPost('class_ids') ?? [];
        if (!is_array($classIds)) $classIds = [$classIds];

        $subModel = new SubjectModel();
        $pivot = new ClassSubjectModel();

        $subModel->update($id, ['name'=>$name]);
        $pivot->where('subject_id',$id)->delete();
        foreach ($classIds as $cid) {
            if ($cid) $pivot->insert(['class_id'=>(int)$cid, 'subject_id'=>$id]);
        }
        return $this->response->setJSON(['ok'=>true]);
    }

    public function delete($id)
    {
        $subModel = new SubjectModel();
        $pivot = new ClassSubjectModel();
        $pivot->where('subject_id',$id)->delete();
        $subModel->delete($id);
        return redirect()->to('/subjects')->with('success','Subject deleted');
    }
}
