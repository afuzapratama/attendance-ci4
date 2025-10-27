<?php
namespace App\Controllers;
use App\Models\ClassModel;
use App\Models\SubjectModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Config\Attendance as AttendanceConfig;

class ReportsController extends BaseController
{
    public function index()
    {
        $classModel = new ClassModel();
        $subjectModel = new SubjectModel();

        $data['classes'] = $classModel->orderBy('name','asc')->findAll();
        $data['subjects'] = $subjectModel->orderBy('name','asc')->findAll();

        $q = [
            'start' => $this->request->getGet('start') ?: date('Y-m-01'),
            'end' => $this->request->getGet('end') ?: date('Y-m-t'),
            'class_id' => (int) ($this->request->getGet('class_id') ?? 0),
            'subject_id' => (int) ($this->request->getGet('subject_id') ?? 0),
        ];
        $data['q'] = $q;

        $rows = [];
        if ($q['class_id'] && $q['subject_id']) {
            $rows = $this->recapRows($q['start'], $q['end'], $q['class_id'], $q['subject_id']);
        }
        $data['rows'] = $rows;

        return view('reports/index', $data);
    }

    public function exportCsv()
    {
        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');
        $classId = (int) ($this->request->getGet('class_id') ?? 0);
        $subjectId = (int) ($this->request->getGet('subject_id') ?? 0);

        $rows = $this->recapRows($start, $end, $classId, $subjectId);

        $csv = "student_name,H,I,S,A,Total,AttendanceRate\n";
        foreach ($rows as $r) {
            $csv .= "{$r['name']},{$r['H']},{$r['I']},{$r['S']},".
                    "{$r['A']},".($r['H']+$r['I']+$r['S']+$r['A']).",". $r['rate'] . "\n";
        }
        return $this->response
            ->setStatusCode(ResponseInterface::HTTP_OK)
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="recap.csv"')
            ->setBody($csv);
    }

    public function exportPdf()
    {
        if (!class_exists('\\Dompdf\\Dompdf')) {
            return redirect()->to('/reports?'.http_build_query($this->request->getGet()))
                ->with('error','Dompdf belum terpasang. Jalankan: composer require dompdf/dompdf');
        }
        $start = $this->request->getGet('start');
        $end = $this->request->getGet('end');
        $classId = (int) $this->request->getGet('class_id');
        $subjectId = (int) $this->request->getGet('subject_id');
        $rows = $this->recapRows($start, $end, $classId, $subjectId);

        $html = view('reports/pdf', ['rows'=>$rows, 'start'=>$start,'end'=>$end]);
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        return $dompdf->stream('rekap.pdf');
    }

    private function recapRows($start, $end, $classId, $subjectId)
    {
        $cfg = new AttendanceConfig();
        $db = db_connect();
        $sql = <<<'SQL'
            SELECT st.id as student_id, st.name,
                SUM(CASE WHEN ar.status='H' THEN 1 ELSE 0 END) as H,
                SUM(CASE WHEN ar.status='I' THEN 1 ELSE 0 END) as I,
                SUM(CASE WHEN ar.status='S' THEN 1 ELSE 0 END) as S,
                SUM(CASE WHEN ar.status='A' THEN 1 ELSE 0 END) as A
            FROM students st
            JOIN attendance_records ar ON ar.student_id = st.id
            JOIN attendance_sessions s ON s.id = ar.attendance_session_id
            WHERE st.class_id = :classId:
              AND s.subject_id = :subjectId:
              AND s.date BETWEEN :start: AND :end:
            GROUP BY st.id, st.name
            ORDER BY st.name ASC
        SQL;
        $query = $db->query($sql, ['classId'=>$classId,'subjectId'=>$subjectId,'start'=>$start,'end'=>$end]);
        $rows = $query->getResultArray();
        foreach ($rows as &$r) {
            $total = $r['H'] + $r['I'] + $r['S'] + $r['A'];
            $weighted = $r['H']*$cfg->weightH + $r['I']*$cfg->weightI + $r['S']*$cfg->weightS + $r['A']*$cfg->weightA;
            $r['rate'] = $total ? round(($weighted / $total) * 100, 2) : 0;
        }
        return $rows;
    }
}
