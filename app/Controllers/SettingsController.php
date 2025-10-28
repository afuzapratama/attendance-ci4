<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SettingsModel;

class SettingsController extends BaseController
{
    public function index()
    {
        $S = new SettingsModel();
        $data = [
            'school_name' => $S->getVal('school_name', ''),
            'school_logo' => $S->getVal('school_logo', ''),
            'date_format' => $S->getVal('date_format', 'Y-m-d'),
            'weight_h'    => $S->getVal('weight_h', '1.0'),
            'weight_i'    => $S->getVal('weight_i', '0.9'),
            'weight_s'    => $S->getVal('weight_s', '0.9'),
            'weight_a'    => $S->getVal('weight_a', '0.0'),
            'title' => "Settings"
        ];
        return view('settings/index', $data);
    }

    public function save()
    {
        $S = new SettingsModel();

        // teks & angka
        $S->setVal('school_name', (string) $this->request->getPost('school_name'));
        $S->setVal('date_format', (string) $this->request->getPost('date_format'));
        $S->setVal('weight_h',  (string) $this->request->getPost('weight_h'));
        $S->setVal('weight_i',  (string) $this->request->getPost('weight_i'));
        $S->setVal('weight_s',  (string) $this->request->getPost('weight_s'));
        $S->setVal('weight_a',  (string) $this->request->getPost('weight_a'));

        // logo -> simpan di public/uploads/logo
        $file = $this->request->getFile('school_logo');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = strtolower($file->getExtension() ?: pathinfo($file->getName(), PATHINFO_EXTENSION));
            $allowed = ['png','jpg','jpeg','webp']; // format aman untuk UI; PDF paling aman png/jpg
            if (!in_array($ext, $allowed, true)) {
                return redirect()->back()->with('error', 'Format logo harus PNG/JPG/WebP');
            }

            $dir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'logo';
            if (!is_dir($dir)) @mkdir($dir, 0775, true);

            $newName = 'logo_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            $file->move($dir, $newName);

            // path relatif untuk web (dipakai di img src & diserialisasi ke data-uri saat PDF)
            $relPath = 'uploads/logo/' . $newName;

            // hapus logo lama kalau ada
            $old = $S->getVal('school_logo');
            if ($old && is_file(FCPATH . ltrim($old, '/'))) {
                @unlink(FCPATH . ltrim($old, '/'));
            }

            $S->setVal('school_logo', $relPath);
        }

        return redirect()->to('/settings')->with('success', 'Settings saved');
    }

    public function year()
    {
        $db = db_connect();
        $years = $db->table('academic_years')->orderBy('start_date','DESC')->get()->getResultArray();
        $S = new SettingsModel();
        $active = (int)$S->getVal('active_year_id', 0);
        
        return view('settings/year', ['years'=>$years, 'active'=>$active,'title' => "Tahun Ajaran"]);
    }

    public function saveYear()
    {
        $db = db_connect();
        $name  = trim((string)$this->request->getPost('name'));
        $start = $this->request->getPost('start_date');
        $end   = $this->request->getPost('end_date');
        if (!$name) return redirect()->back()->with('error','Nama tahun ajaran wajib diisi');

        $db->table('academic_years')->insert([
            'name'=>$name,'start_date'=>$start,'end_date'=>$end,'is_active'=>0,'created_at'=>date('Y-m-d H:i:s')
        ]);
        return redirect()->to('/settings/year')->with('success','Tahun ajaran ditambahkan');
    }

    public function activateYear($id)
    {
        $db = db_connect();
        $db->table('academic_years')->update(['is_active'=>0]);
        $db->table('academic_years')->where('id', (int)$id)->update(['is_active'=>1]);
        $S = new SettingsModel(); $S->setVal('active_year_id', (string)(int)$id);
        return redirect()->to('/settings/year')->with('success','Tahun ajaran diaktifkan');
    }

    public function copyClasses()
    {
        $db = db_connect();
        $src = (int)$this->request->getPost('src_year_id');
        $S = new SettingsModel(); $dst = (int)$S->getVal('active_year_id', 0);
        if (!$src || !$dst) return redirect()->back()->with('error','Pilih TA sumber & pastikan TA aktif.');

        $rows = $db->table('classes')->where('academic_year_id',$src)->get()->getResultArray();
        $copied = 0;
        foreach ($rows as $r) {
            $exists = $db->table('classes')->where(['academic_year_id'=>$dst,'code'=>$r['code']])->get()->getFirstRow('array');
            if ($exists) continue;
            unset($r['id']);
            $r['academic_year_id'] = $dst;
            $r['created_at'] = date('Y-m-d H:i:s');
            $r['updated_at'] = null;
            $db->table('classes')->insert($r);
            $copied++;
        }
        return redirect()->back()->with('success', "Kelas berhasil diduplikasi: {$copied}");
    }


    
}
