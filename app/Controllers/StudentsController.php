<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Libraries\YearService;

class StudentsController extends Controller
{

    protected function jsonOk(array $extra = []) {
        return $this->response->setJSON(array_merge(['ok'=>true], $extra));
    }
    protected function jsonBad(string $msg, array $extra = []) {
        return $this->response->setStatusCode(422)->setJSON(array_merge(['ok'=>false,'message'=>$msg], $extra));
    }

    public function index()
    {
        $db = db_connect();

        // --- Tahun ajaran (dropdown)
        $years = $db->table('academic_years')
            ->select('id,name,start_date,end_date,is_active')
            ->orderBy('start_date','DESC')
            ->get()->getResultArray();

        $activeYearId = YearService::currentId(); // bisa null
        $yearId = (int) ($this->request->getGet('year_id') ?? 0);
        if (!$yearId && $activeYearId) {
            $yearId = (int) $activeYearId;
        }

        // --- Kelas (filter by year kalau ada)
        $classesQ = $db->table('classes')->select('id,name,code')->orderBy('name','ASC');
        if ($yearId) {
            $classesQ->where('academic_year_id', $yearId);
        }
        $classes = $classesQ->get()->getResultArray();

        // NEW: kalau hasilnya kosong tapi user memang punya data lama, fallback tanpa filter
        if (!$classes && $yearId) {
            $classes = $db->table('classes')
                ->select('id,name,code')->orderBy('name','ASC')
                ->get()->getResultArray();
        }

        // --- siswa (opsional per kelas)
        $classId  = (int) ($this->request->getGet('class_id') ?? 0);
        $students = [];
        if ($classId) {
            $students = $db->table('students s')
               ->select('s.id,s.name,s.nis,s.class_id,c.name as class_name,c.code as class_code')
                ->join('classes c','c.id = s.class_id','left')
                ->where('s.class_id', $classId)
                ->orderBy('s.name','ASC')
                ->get()->getResultArray();
        }

        // partial untuk replace tbody via fetch
        if ($this->request->isAJAX() || $this->request->getGet('partial')) {
            return view('students/_rows_compact', ['students' => $students]);
        }

        return view('students/index', [
            'years'    => $years,
            'yearId'   => $yearId,
            'classes'  => $classes,
            'classId'  => $classId,
            'students' => $students,
            'title' => "Siswa"
        ]);
    }

    public function store()
    {
        $db  = db_connect();
        $req = $this->request;

        $name    = trim((string)$req->getPost('name'));
        $nis     = trim((string)$req->getPost('nis'));
        $classId = (int)$req->getPost('class_id');

        if ($name === '' || !$classId) {
            $msg = 'Nama dan Kelas wajib.';
            return $req->isAJAX() ? $this->jsonBad($msg) : redirect()->back()->with('error',$msg);
        }

        $yearId = YearService::currentId();
        $db->table('students')->insert([
        'name' => $name,
        'nis'  => $nis,
        'class_id' => $classId,
        'academic_year_id' => $yearId,
        'created_at' => date('Y-m-d H:i:s'),
        ]);
        $id = (int)$db->insertID();

        if ($req->isAJAX()) return $this->jsonOk(['id'=>$id]);

        return redirect()->to('/students?class_id='.$classId)->with('success','Siswa ditambahkan.');
    }

    public function update($id)
    {
        $db  = db_connect();
        $req = $this->request;

        $id      = (int)$id;
        $name    = trim((string)$req->getPost('name'));
        $nis     = trim((string)$req->getPost('nis'));
        $classId = (int)$req->getPost('class_id');

        if ($id<=0 || $name==='' || !$classId) {
            $msg = 'ID/Nama/Kelas tidak valid.';
            return $req->isAJAX() ? $this->jsonBad($msg) : redirect()->back()->with('error',$msg);
        }

        $db->table('students')->where('id',$id)->update([
            'name'     => $name,
            'nis'      => $nis ?: null,
            'class_id' => $classId,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($req->isAJAX()) return $this->jsonOk();

        return redirect()->to('/students?class_id='.$classId)->with('success','Siswa diperbarui.');
    }

    public function delete($id)
    {
        $db  = db_connect();
        $req = $this->request;
        $id  = (int)$id;

        if ($id<=0) {
            $msg = 'ID tidak valid.';
            return $req->isAJAX() ? $this->jsonBad($msg) : redirect()->back()->with('error',$msg);
        }

        // optional: ambil class_id agar bisa redirect kembali ke kelas yang sama
        $stu = $db->table('students')->select('class_id')->where('id',$id)->get()->getRowArray();
        $db->table('students')->where('id',$id)->delete();

        if ($req->isAJAX()) return $this->jsonOk();

        $q = $stu && $stu['class_id'] ? '?class_id='.$stu['class_id'] : '';
        return redirect()->to('/students'.$q)->with('success','Siswa dihapus.');
    }


    public function exportCsv()
    {
        $classId = (int) $this->request->getGet('class_id');
        if (!$classId) return $this->response->setStatusCode(400)->setBody('class_id required');

        $db = db_connect();
        $rows = $db->table('students s')
            ->select('s.name,s.nis,c.code as class_code')
            ->join('classes c', 'c.id = s.class_id', 'left')
            ->where('s.class_id', $classId)
            ->orderBy('s.name', 'ASC')
            ->get()->getResultArray();

        $csv  = "name,nis,class_code\n";
        foreach ($rows as $r) {
            $csv .= sprintf(
                "\"%s\",\"%s\",\"%s\"\n",
                str_replace('"', '""', $r['name']),
                str_replace('"', '""', $r['nis']),
                str_replace('"', '""', $r['class_code'])
            );
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="students.csv"')
            ->setBody($csv);
    }

    public function importCsv()
    {
        $file = $this->request->getFile('csv');
        if (!$file || !$file->isValid()) {
            return $this->response->setJSON(['ok' => false, 'msg' => 'File CSV tidak valid']);
        }

        $db = db_connect();
        $fh = fopen($file->getTempName(), 'r');
        $n  = 0;

        while (($line = fgetcsv($fh)) !== false) {
            if (count($line) < 3) continue;
            [$name, $nis, $classCode] = $line;
            $name = trim($name);
            $nis  = trim($nis);
            $classCode = trim($classCode);

            if ($name === '' || $classCode === '') continue;

            $class = $db->table('classes')->select('id')->where('code', $classCode)->get()->getRowArray();
            if (!$class) continue;

            $yearId = YearService::currentId();
            $db->table('students')->insert([
                'name'     => mb_strtoupper($name, 'UTF-8'),
                'nis'      => $nis,
                'class_id' => (int)$class['id'],
                'academic_year_id' => $yearId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $n++;
        }
        fclose($fh);

        return $this->response->setJSON(['ok' => true, 'count' => $n]);
    }
}
