<?php
namespace App\Controllers;
use App\Models\StudentModel;
use App\Models\ClassModel;
use CodeIgniter\HTTP\ResponseInterface;

class StudentsController extends BaseController
{
    public function index()
    {
        $studentModel = new StudentModel();
        $classModel = new ClassModel();
        $selectedClassId = (int) ($this->request->getGet('class_id') ?? 0);
        $data['classes'] = $classModel->orderBy('name', 'asc')->findAll();
        $data['selectedClassId'] = $selectedClassId;

        $builder = $studentModel
            ->select('students.*, classes.name as class_name, classes.code as class_code')
            ->join('classes', 'classes.id = students.class_id', 'left')
            ->orderBy('students.name','asc');

        if ($selectedClassId > 0) {
            $builder->where('students.class_id', $selectedClassId);
            $data['students'] = $builder->findAll();
        } else {
            $data['students'] = [];
        }
        return view('students/index', $data);
    }

    public function exportCsv()
    {
        $studentModel = new StudentModel();
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $builder = $studentModel->select('name, nis, class_id')->orderBy('name','asc');
        if ($classId > 0) $builder->where('class_id', $classId);
        $students = $builder->findAll();

        $csv = "name,nis,class_id,class_code\n";
        foreach ($students as $s) {
            $csv .= "{$s['name']},{$s['nis']},{$s['class_id']},"."\n";
        }
        return $this->response->setStatusCode(ResponseInterface::HTTP_OK)
            ->setHeader('Content-Type','text/csv')
            ->setHeader('Content-Disposition','attachment; filename="students.csv"')
            ->setBody($csv);
    }

    public function create()
    {
        $classModel = new ClassModel();
        $data['classes'] = $classModel->orderBy('name','asc')->findAll();
        return view('students/create', $data);
    }

    public function store()
    {
        $upper = fn($s)=> (function_exists('mb_strtoupper') ? mb_strtoupper($s, 'UTF-8') : strtoupper($s));
        $model = new StudentModel();
        $model->insert([
            'name' => $upper($this->request->getPost('name')),
            'nis'  => $this->request->getPost('nis'),
            'class_id' => $this->request->getPost('class_id'),
        ]);
        return redirect()->to('/students?class_id='.$this->request->getPost('class_id'))->with('success','Student created');
    }

    public function edit($id)
    {
        $studentModel = new StudentModel();
        $classModel = new ClassModel();
        $data['student'] = $studentModel->find($id);
        $data['classes'] = $classModel->orderBy('name','asc')->findAll();
        return view('students/edit', $data);
    }

    public function update($id)
    {
        $upper = fn($s)=> (function_exists('mb_strtoupper') ? mb_strtoupper($s, 'UTF-8') : strtoupper($s));
        $model = new StudentModel();
        $model->update($id, [
            'name' => $upper($this->request->getPost('name')),
            'nis'  => $this->request->getPost('nis'),
            'class_id' => $this->request->getPost('class_id'),
        ]);
        return redirect()->to('/students?class_id='.$this->request->getPost('class_id'))->with('success','Student updated');
    }

    public function delete($id)
    {
        $model = new StudentModel();
        $student = $model->find($id);
        $model->delete($id);
        $backClass = $student['class_id'] ?? 0;
        return redirect()->to('/students?class_id='.$backClass)->with('success','Student deleted');
    }

public function importCsv()
{
    $file = $this->request->getFile('csv');
    if (!$file || !$file->isValid()) {
        return redirect()->back()->with('error', 'Invalid CSV');
    }

    $classModel = new \App\Models\ClassModel();
    $model      = new \App\Models\StudentModel();
    $upper      = fn($s) => (function_exists('mb_strtoupper') ? mb_strtoupper($s, 'UTF-8') : strtoupper($s));

    $tmp = $file->getTempName();

    // --- Delimiter detection (',', ';', tab)
    $sample = file_get_contents($tmp, false, null, 0, 2048);
    $delimiter = ',';
    $counts = [',' => substr_count($sample, ','), ';' => substr_count($sample, ';'), "\t" => substr_count($sample, "\t")];
    arsort($counts);
    $delimiter = key($counts);

    $fp = fopen($tmp, 'r');

    // --- Strip UTF-8 BOM jika ada
    $bom = fread($fp, 3);
    if ($bom !== "\xEF\xBB\xBF") {
        fseek($fp, 0);
    }

    $first = fgetcsv($fp, 0, $delimiter);
    if ($first === false) {
        return redirect()->back()->with('error', 'CSV kosong');
    }

    // Cek apakah baris pertama adalah header
    $looksHeader = false;
    foreach ($first as $col) {
        $key = strtolower(trim($col));
        if (in_array($key, ['name','nama','nis','class_code','class_id'])) {
            $looksHeader = true; break;
        }
    }

    $map = [];
    $rows = [];

    if ($looksHeader) {
        // pakai header
        foreach ($first as $i => $col) {
            $map[strtolower(trim($col))] = $i;
        }
    } else {
        // tanpa header -> asumsikan urutan dasar
        $map['name'] = 0;
        $map['nis']  = (count($first) > 1) ? 1 : null;
        // sisanya nanti kita deteksi per-baris (bisa di kolom ke-3/4 dst)
        $rows[] = $first; // baris pertama dianggap data
    }

    // kumpulkan sisa baris
    while (($row = fgetcsv($fp, 0, $delimiter)) !== false) {
        // skip baris kosong
        if (count(array_filter($row, fn($x) => trim((string)$x) !== '')) === 0) continue;
        $rows[] = $row;
    }
    fclose($fp);

    $imported = 0;
    $lastCid  = 0;

    foreach ($rows as $row) {
            $name = isset($map['name']) && $map['name'] !== null ? ($row[$map['name']] ?? '') : '';
            $nis  = isset($map['nis'])  && $map['nis']  !== null ? ($row[$map['nis']]  ?? '') : '';

            // Ambil class_code / class_id
            $classCode = '';
            $classId   = '';

            if (isset($map['class_code'])) {
                $classCode = trim((string)($row[$map['class_code']] ?? ''));
            } elseif (isset($map['class_id'])) {
                $classId = trim((string)($row[$map['class_id']] ?? ''));
            } else {
                // Tanpa header: cari kolom terakhir yang berisi dari index >=2
                for ($i = count($row) - 1; $i >= 2; $i--) {
                    $val = trim((string)$row[$i]);
                    if ($val !== '' && $val !== '-') { // abaikan placeholder '-'
                        if (ctype_digit($val)) $classId = $val; else $classCode = $val;
                        break;
                    }
                }
            }

            // Resolve class_id dari code/id
            $cid = null;
            if ($classCode !== '') {
                $cls = $classModel->where('code', $classCode)->first();
                if ($cls) $cid = (int)$cls['id'];
            }
            if (!$cid && $classId !== '') {
                $cid = (int)$classId;
            }

            if ($name !== '' && $cid) {
                $model->insert([
                    'name'     => $upper($name),
                    'nis'      => $nis,
                    'class_id' => $cid,
                ]);
                $imported++;
                $lastCid = $cid;
            }
        }

        return redirect()->to('/students?class_id=' . ($lastCid ?: 0))
            ->with('success', "Imported {$imported} students");
    }

}
