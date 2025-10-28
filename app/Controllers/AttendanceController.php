<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\YearService;
use CodeIgniter\Exceptions\PageNotFoundException;

class AttendanceController extends BaseController
{
    private function csrf()
    {
        return function_exists('csrf_hash') ? csrf_hash() : null;
    }

    public function index()
    {
        $db = db_connect();
        $yearId = YearService::currentId();
        if ($yearId === null) {
            return redirect()->to('/settings/year')->with('error', 'Tahun ajaran aktif belum diset');
        }

        // Ambil kelas untuk tahun aktif
        $classes = $db->table('classes')
            ->select('id, name, academic_year_id')
            ->where('academic_year_id', $yearId)
            ->orderBy('name', 'ASC')
            ->get()->getResultArray();

        $notice = null;
        if (!$classes) {
            // Fallback: tampilkan semua kelas (sementara), beri pesan
            $classes = $db->table('classes')
                ->select('id, name')
                ->orderBy('name', 'ASC')
                ->get()->getResultArray();
            $notice = 'Tidak ditemukan kelas untuk tahun ajaran aktif. Menampilkan semua kelas. 
                    Silakan salin/atur kelas di menu Settings → Tahun Ajaran.';
        }

        $subjects = $db->table('subjects')->select('id, name')->orderBy('name', 'ASC')->get()->getResultArray();
        $today    = date('Y-m-d');

        return view('attendance/index', [
            'classes'  => $classes,
            'subjects' => $subjects,
            'today'    => $today,
            'notice'   => $notice,   // ← kirim ke view
            'title'    => "Absensi"
        ]);
    }

    public function createOrGetSession()
    {
        try {
            $date      = (string) $this->request->getPost('date');
            $classId   = (int) $this->request->getPost('class_id');
            $subjectRaw = $this->request->getPost('subject_id');
            $subjectId = ($subjectRaw === '' || $subjectRaw === null) ? null : (int)$subjectRaw;

            $yearId    = YearService::currentId();
            $db        = db_connect();

            $builder = $db->table('attendance_sessions')->where([
                'date' => $date,
                'class_id' => $classId,
                'academic_year_id' => $yearId,
            ]);
            if ($subjectId === null) $builder->where('subject_id', null);
            else $builder->where('subject_id', $subjectId);

            $session = $builder->get()->getFirstRow('array');
            if (!$session) {
                $ins = [
                    'date' => $date,
                    'class_id' => $classId,
                    'academic_year_id' => $yearId,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                if ($subjectId !== null) $ins['subject_id'] = $subjectId;
                $db->table('attendance_sessions')->insert($ins);
                $sessionId = $db->insertID();
            } else {
                $sessionId = (int)$session['id'];
            }

            $students = $db->table('students s')
                ->select('s.id, s.name')
                ->where('s.class_id', $classId)
                // toleransi: jika kolom academic_year_id di students belum terisi,
                // tetap tampilkan (NULL/0) agar tidak kosong
                ->groupStart()
                ->where('s.academic_year_id', $yearId)
                ->orWhere('s.academic_year_id', null)
                ->orWhere('s.academic_year_id', 0)
                ->groupEnd()
                ->orderBy('s.name', 'ASC')
                ->get()->getResultArray();

            $recordsRows = $db->table('attendance_records')
                ->select('student_id, status, note, file_path, id')
                ->where('attendance_session_id', $sessionId)->get()->getResultArray();

            $records = [];
            $notes = [];
            foreach ($recordsRows as $r) {
                if ($r['status']) $records[(int)$r['student_id']] = $r['status'];
                if (!empty($r['note']) || !empty($r['file_path'])) {
                    $notes[(int)$r['student_id']] = [
                        'note' => $r['note'] ?? '',
                        'file_url' => !empty($r['file_path']) ? base_url($r['file_path']) : null,
                        'record_id' => (int)$r['id'],
                    ];
                }
            }

            return $this->response->setJSON([
                'csrf'       => $this->csrf(),
                'session_id' => $sessionId,
                'students'   => $students,
                'records'    => $records,
                'notes'      => $notes,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'createOrGetSession failed: {msg}', ['msg' => $e->getMessage()]);
            return $this->response->setStatusCode(500)
                ->setJSON(['error' => 'db', 'msg' => $e->getMessage(), 'csrf' => $this->csrf()]);
        }
    }

    public function saveRecord()
    {
        $sessionId = (int)$this->request->getPost('session_id');
        $studentId = (int)$this->request->getPost('student_id');
        $status    = strtoupper((string)$this->request->getPost('status'));
        if (!in_array($status, ['H', 'I', 'S', 'A'], true)) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Invalid status', 'csrf' => $this->csrf()]);
        }

        $db  = db_connect();
        $row = $db->table('attendance_records')->where(['attendance_session_id' => $sessionId, 'student_id' => $studentId])->get()->getFirstRow('array');
        if ($row) {
            $db->table('attendance_records')->where('id', $row['id'])->update(['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
        } else {
            $db->table('attendance_records')->insert([
                'attendance_session_id' => $sessionId,
                'student_id' => $studentId,
                'status' => $status,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        return $this->response->setJSON(['message' => 'Saved', 'csrf' => $this->csrf()]);
    }

    public function saveNote()
    {
        try {
            $sessionId = (int)$this->request->getPost('session_id');
            $studentId = (int)$this->request->getPost('student_id');
            $note      = (string)$this->request->getPost('note');

            if (!$sessionId || !$studentId) {
                return $this->response->setStatusCode(422)
                    ->setJSON(['message' => 'Data tidak lengkap', 'csrf' => $this->csrf()]);
            }

            $db  = db_connect();
            $row = $db->table('attendance_records')
                ->where(['attendance_session_id' => $sessionId, 'student_id' => $studentId])
                ->get()->getFirstRow('array');

            // --- siapkan folder upload (writable/uploads/notes)
            $relDir  = 'uploads/notes';                   // simpan relatif terhadap WRITEPATH
            $absDir  = rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $relDir;
            if (!is_dir($absDir)) {
                @mkdir($absDir, 0775, true);
            }
            if (!is_dir($absDir) || !is_writable($absDir)) {
                return $this->response->setStatusCode(500)
                    ->setJSON(['message' => 'Folder upload tidak bisa dipakai', 'csrf' => $this->csrf()]);
            }

            // --- proses file (opsional)
            $filePath = null;
            $file = $this->request->getFile('file');
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $allowed = ['jpg','jpeg','png','webp','pdf'];
                $ext = strtolower($file->getExtension() ?: '');
                if (!in_array($ext, $allowed, true)) {
                    return $this->response->setStatusCode(422)
                        ->setJSON(['message' => 'Tipe file tidak didukung', 'csrf' => $this->csrf()]);
                }
                $newName = $sessionId . '_' . $studentId . '_' . time() . '.' . $ext;
                $file->move($absDir, $newName);
                // simpan hanya path relatif dari WRITEPATH (tanpa "writable/")
                $filePath = $relDir . '/' . $newName;
            }

            if ($row) {
                $data = ['note' => $note, 'updated_at' => date('Y-m-d H:i:s')];
                if ($filePath) {
                    $data['file_path'] = $filePath;
                }
                $db->table('attendance_records')->where('id', $row['id'])->update($data);
                $recordId = (int) $row['id'];
            } else {
                $ins = [
                    'attendance_session_id' => $sessionId,
                    'student_id'            => $studentId,
                    'status'                => 'I', // default jika baru ada catatan
                    'note'                  => $note,
                    'file_path'             => $filePath,
                    'created_at'            => date('Y-m-d H:i:s'),
                ];
                $db->table('attendance_records')->insert($ins);
                $recordId = (int) $db->insertID();
            }

            return $this->response->setJSON([
                'message'   => 'OK',
                'record_id' => $recordId,
                'csrf'      => $this->csrf(),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'saveNote failed: {msg}', ['msg' => $e->getMessage()]);
            return $this->response->setStatusCode(500)
                ->setJSON(['message' => 'Gagal menyimpan catatan', 'csrf' => $this->csrf()]);
        }
    }


     public function getNote()
    {
        $sessionId = (int)$this->request->getGet('session_id');
        $studentId = (int)$this->request->getGet('student_id');

        $db = db_connect();
        $r = $db->table('attendance_records')
            ->select('id, note, file_path')
            ->where(['attendance_session_id' => $sessionId, 'student_id' => $studentId])
            ->get()->getFirstRow('array');

        if (!$r) {
            return $this->response->setJSON(['note' => null]);
        }

        // generate URL lewat route download agar aman
        $fileUrl = (!empty($r['file_path'])) ? site_url('attendance/file/' . (int)$r['id']) : null;

        return $this->response->setJSON([
            'note' => [
                'text'     => $r['note'] ?? '',
                'file_url' => $fileUrl,
                'record_id'=> (int) $r['id'],
            ]
        ]);
    }

    public function downloadNoteFile($id)
    {
        $id = (int) $id;
        $db = db_connect();
        $row = $db->table('attendance_records')
            ->select('file_path')->where('id', $id)->get()->getFirstRow('array');

        if (!$row || empty($row['file_path'])) {
            throw PageNotFoundException::forPageNotFound();
        }

        $full = rtrim(WRITEPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $row['file_path'];
        if (!is_file($full)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response->download($full, null)
            ->setFileName(basename($full)); // nama file saat diunduh
    }

}
