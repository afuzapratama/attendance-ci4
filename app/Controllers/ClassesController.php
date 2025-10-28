<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Libraries\YearService;

class ClassesController extends Controller
{
    public function index()
    {
        $db = db_connect();
        $classes = $db->table('classes')
            ->select('id,name,code')
            ->orderBy('name','ASC')
            ->get()->getResultArray();

        // === PATUH KE KONVENSI KAMU ===
        // kalau request partial (AJAX / ?partial=1) -> kembalikan HANYA <tr>…</tr>
        if ($this->request->isAJAX() || $this->request->getGet('partial')) {
            return view('classes/_rows_compact', ['classes' => $classes]);
        }

        // selain itu -> render halaman penuh
        return view('classes/index', ['classes' => $classes,'title' => "Kelas"]);
    }

    public function ajaxStore()
    {
        $name = trim((string) $this->request->getPost('name'));
        $code = trim((string) $this->request->getPost('code'));

        if ($name === '') {
            return $this->response->setJSON(['ok'=>false,'msg'=>'Nama wajib diisi']);
        }

        // Normalisasi nama ke UPPER untuk deteksi duplikat
        $upper = mb_strtoupper($name, 'UTF-8');
        $db = db_connect();

        // Cegah nama duplikat (case-insensitive)
        $exists = $db->table('classes')->where('UPPER(name)', $upper)->countAllResults();
        if ($exists > 0) {
            return $this->response->setJSON(['ok'=>false,'msg'=>'Nama kelas sudah ada']);
        }

        // Auto-code jika kosong
        if ($code === '') {
            $last = $db->table('classes')->selectMax('id')->get()->getRowArray();
            $seq  = (int)($last['id'] ?? 0) + 1;
            $code = 'KLS' . str_pad((string)$seq, 3, '0', STR_PAD_LEFT);
        }

        $id = null;
        $yearId = YearService::currentId();
        $db->table('classes')->insert([
        'name' => $name,
        'code' => $code,
        'academic_year_id' => $yearId,
        'created_at' => date('Y-m-d H:i:s'),
        ]);
        $id = $db->insertID();

        return $this->response->setJSON(['ok'=>true,'id'=>$id]);
    }

    public function ajaxUpdate($id)
    {
        $id   = (int) $id;
        $name = trim((string) $this->request->getPost('name'));
        $code = trim((string) $this->request->getPost('code'));

        if ($name === '') {
            return $this->response->setJSON(['ok'=>false,'msg'=>'Nama wajib diisi']);
        }

        $upper = mb_strtoupper($name, 'UTF-8');
        $db = db_connect();

        // Cegah duplikat nama dengan mengabaikan baris sendiri
        $exists = $db->table('classes')
            ->where('UPPER(name)', $upper)
            ->where('id !=', $id)
            ->countAllResults();
        if ($exists > 0) {
            return $this->response->setJSON(['ok'=>false,'msg'=>'Nama kelas sudah ada']);
        }

        $data = [
            'name' => $upper,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($code !== '') $data['code'] = $code;

        $db->table('classes')->where('id', $id)->update($data);

        return $this->response->setJSON(['ok'=>true]);
    }

    public function delete($id)
    {
        $db = db_connect();
        $db->table('classes')->where('id',(int)$id)->delete();
        return $this->response->setJSON(['ok'=>true]);
    }
}
