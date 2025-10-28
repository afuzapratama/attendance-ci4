<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class SubjectsController extends Controller
{
    public function index()
    {
        $db = db_connect();

        // daftar mapel + agregasi kelas
        $subjects = $db->query("
            SELECT s.id, s.name,
                   COALESCE(GROUP_CONCAT(CONCAT(c.name,' (',c.code,')') ORDER BY c.name SEPARATOR ', '),'—') AS classes_line,
                   COALESCE(GROUP_CONCAT(c.id ORDER BY c.name SEPARATOR ','),'') AS class_ids
            FROM subjects s
            LEFT JOIN class_subjects cs ON cs.subject_id = s.id
            LEFT JOIN classes c ON c.id = cs.class_id
            GROUP BY s.id, s.name
            ORDER BY s.name ASC
        ")->getResultArray();

        // untuk modal (multi select)
        $classes = $db->table('classes')
            ->select('id,name,code')->orderBy('name','ASC')->get()->getResultArray();

        // partial body untuk refresh via AJAX
        if ($this->request->isAJAX() || $this->request->getGet('partial')) {
            return view('subjects/_rows_compact', ['rows' => $subjects]);
        }

        return view('subjects/index', [
            'subjects' => $subjects,
            'classes'  => $classes,
            'title' => "Mapel"
        ]);
    }

    public function ajaxStore()
    {
        $db   = db_connect();
        $name = strtoupper(trim((string)$this->request->getPost('name')));

        if ($name === '') {
            return $this->response->setJSON(['ok'=>false,'msg'=>'Nama mapel wajib diisi','csrf'=>csrf_hash()]);
        }

        // dedupe nama (case-insensitive)
        $dup = $db->table('subjects')->where('UPPER(name)', $name)->countAllResults();
        if ($dup) {
            return $this->response->setJSON(['ok'=>false,'msg'=>'Nama mapel sudah ada','csrf'=>csrf_hash()]);
        }

        $db->table('subjects')->insert(['name'=>$name, 'created_at'=>date('Y-m-d H:i:s')]);
        $id = (int)$db->insertID();

        $classIds = array_filter(array_map('intval', (array)$this->request->getPost('class_ids')));
        foreach ($classIds as $cid) {
            // aman dari duplikat (MySQL)
            $db->query('INSERT IGNORE INTO class_subjects (class_id, subject_id) VALUES (?,?)', [$cid, $id]);
        }

        return $this->response->setJSON(['ok'=>true,'id'=>$id,'csrf'=>csrf_hash()]);
    }

    public function ajaxUpdate($id)
    {
        $db   = db_connect();
        $id   = (int)$id;
        $name = strtoupper(trim((string)$this->request->getPost('name')));

        if ($name === '') {
            return $this->response->setJSON(['ok'=>false,'msg'=>'Nama mapel wajib diisi','csrf'=>csrf_hash()]);
        }

        $dup = $db->table('subjects')->where('UPPER(name)', $name)->where('id !=', $id)->countAllResults();
        if ($dup) {
            return $this->response->setJSON(['ok'=>false,'msg'=>'Nama mapel sudah dipakai','csrf'=>csrf_hash()]);
        }

        $db->table('subjects')->where('id',$id)->update(['name'=>$name]);

        // sync pivot
        $newIds = array_filter(array_map('intval', (array)$this->request->getPost('class_ids')));
        $curIds = array_map(
            fn($r)=>(int)$r['class_id'],
            $db->table('class_subjects')->select('class_id')->where('subject_id',$id)->get()->getResultArray()
        );

        $toAdd = array_values(array_diff($newIds, $curIds));
        $toDel = array_values(array_diff($curIds, $newIds));

        if ($toDel) {
            $db->table('class_subjects')->where('subject_id',$id)->whereIn('class_id',$toDel)->delete();
        }
        foreach ($toAdd as $cid) {
            $db->table('class_subjects')->insert(['class_id'=>$cid,'subject_id'=>$id]);
        }

        return $this->response->setJSON(['ok'=>true,'id'=>$id,'csrf'=>csrf_hash()]);
    }

    public function delete($id)
    {
        $db = db_connect();
        $id = (int)$id;

        $db->transStart();
        $db->table('class_subjects')->where('subject_id',$id)->delete();
        $db->table('subjects')->where('id',$id)->delete();
        $db->transComplete();

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['ok'=>true,'csrf'=>csrf_hash()]);
        }
        return redirect()->to('/subjects');
    }
}
