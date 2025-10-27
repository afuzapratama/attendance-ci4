<?php
namespace App\Controllers;
use App\Models\ClassModel;
use App\Models\StudentModel;
use App\Models\SubjectModel;
use App\Models\AttendanceSessionModel;
use App\Models\AttendanceRecordModel;
use App\Models\AttendanceNoteModel;

class AttendanceController extends BaseController
{
    public function index()
    {
        $classModel = new ClassModel();
        $subjectModel = new SubjectModel();
        $data['classes'] = $classModel->orderBy('name','asc')->findAll();
        $data['subjects'] = $subjectModel->orderBy('name','asc')->findAll();
        $data['today'] = date('Y-m-d');
        return view('attendance/index', $data);
    }

    public function createOrGetSession()
    {
        $date = $this->request->getPost('date');
        $classId = (int) $this->request->getPost('class_id');
        $subjectId = (int) $this->request->getPost('subject_id');

        $sessionModel = new AttendanceSessionModel();
        $recordModel = new AttendanceRecordModel();
        $studentModel = new StudentModel();
        $noteModel = new AttendanceNoteModel();

        $session = $sessionModel->where('date',$date)->where('class_id',$classId)->where('subject_id',$subjectId)->first();
        $sessionId = $session ? $session['id'] : $sessionModel->insert(['date'=>$date,'class_id'=>$classId,'subject_id'=>$subjectId]);

        $students = $studentModel->where('class_id',$classId)->orderBy('name','asc')->findAll();
        $records = $recordModel->where('attendance_session_id', $sessionId)->findAll();

        $recordMap = []; $idMap = [];
        foreach ($records as $r){ $recordMap[$r['student_id']] = $r['status']; $idMap[$r['student_id']] = $r['id']; }

        $notesMap = [];
        if (!empty($idMap)){
            $noteRows = $noteModel->whereIn('attendance_record_id', array_values($idMap))->findAll();
            foreach ($noteRows as $n){
                $sid = array_search($n['attendance_record_id'], $idMap);
                if ($sid !== false) {
                    $notesMap[$sid] = [
                        'id' => $n['id'],
                        'note' => $n['note'],
                        'file_url' => $n['file_path'] ? site_url('/attendance/file/'.$n['id']) : null,
                    ];
                }
            }
        }

        return $this->response->setJSON([
            'session_id'=>$sessionId,
            'students'=>$students,
            'records'=>$recordMap,
            'notes'=>$notesMap,
            'csrf'=>csrf_hash(),
        ]);
    }

    public function saveRecord()
    {
        $sessionId = (int)$this->request->getPost('session_id');
        $studentId = (int)$this->request->getPost('student_id');
        $status = $this->request->getPost('status');
        if (!in_array($status, ['H','I','S','A'])) return $this->response->setStatusCode(422)->setJSON(['message'=>'Invalid status']);

        $recordModel = new AttendanceRecordModel();
        $existing = $recordModel->where('attendance_session_id',$sessionId)->where('student_id',$studentId)->first();
        if ($existing){
            $recordModel->update($existing['id'], ['status'=>$status]);
            $recordId = $existing['id'];
        } else {
            $recordId = $recordModel->insert(['attendance_session_id'=>$sessionId,'student_id'=>$studentId,'status'=>$status]);
        }
        return $this->response->setJSON(['message'=>'Saved','record_id'=>$recordId,'csrf'=>csrf_hash()]);
    }

    public function saveNote()
    {
        $sessionId = (int)$this->request->getPost('session_id');
        $studentId = (int)$this->request->getPost('student_id');
        $noteText = $this->request->getPost('note');

        $recordModel = new AttendanceRecordModel();
        $noteModel = new AttendanceNoteModel();

        $record = $recordModel->where('attendance_session_id',$sessionId)->where('student_id',$studentId)->first();
        $rid = $record ? $record['id'] : $recordModel->insert(['attendance_session_id'=>$sessionId,'student_id'=>$studentId,'status'=>'I']);

        $filePath = null;
        $file = $this->request->getFile('file');
        if ($file && $file->isValid()){
            $newName = $file->getRandomName();
            $file->move(WRITEPATH.'uploads/notes',$newName);
            $filePath = 'writable/uploads/notes/'.$newName;
        }

        $existing = $noteModel->where('attendance_record_id',$rid)->first();
        $payload = ['attendance_record_id'=>$rid,'note'=>$noteText];
        if ($filePath) $payload['file_path'] = $filePath;
        if ($existing) $noteModel->update($existing['id'],$payload); else $noteModel->insert($payload);

        return $this->response->setJSON(['message'=>'Note saved','csrf'=>csrf_hash()]);
    }

    public function getNote()
    {
        $sessionId = (int) $this->request->getGet('session_id');
        $studentId = (int) $this->request->getGet('student_id');

        $recordModel = new AttendanceRecordModel();
        $noteModel = new AttendanceNoteModel();

        $record = $recordModel->where('attendance_session_id',$sessionId)->where('student_id',$studentId)->first();
        if (!$record) return $this->response->setJSON(['note'=>null]);

        $note = $noteModel->where('attendance_record_id',$record['id'])->first();
        if (!$note) return $this->response->setJSON(['note'=>null]);

        return $this->response->setJSON([
            'note' => [
                'text' => $note['note'],
                'file_url' => $note['file_path'] ? site_url('/attendance/file/'.$note['id']) : null,
            ]
        ]);
    }

    public function downloadNoteFile($id)
    {
        $noteModel = new AttendanceNoteModel();
        $note = $noteModel->find($id);
        if (!$note || !$note['file_path']) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $path = ROOTPATH . $note['file_path'];
        return $this->response->download($path, null);
    }
}
