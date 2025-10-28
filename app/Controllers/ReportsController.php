<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\YearService;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportsController extends BaseController
{
    /** Ambil sejumlah setting sebagai associative array. */
    private function getSettings(array $keys): array
    {
        $db = db_connect();
        $rows = $db->table('settings')->select('name,value')->whereIn('name', $keys)->get()->getResultArray();
        $map = [];
        foreach ($rows as $r) $map[$r['name']] = $r['value'];
        return $map;
    }

    /** Query builder untuk rekap (dipakai index, export CSV, export PDF). */
    private function buildRecapQuery($db, int $yearId, ?string $start, ?string $end, ?int $classId, ?int $subjectId)
    {
        $b = $db->table('attendance_records ar')
            ->select(
                "st.id as student_id,
                 st.name as name,
                 SUM(CASE WHEN ar.status='H' THEN 1 ELSE 0 END) as H,
                 SUM(CASE WHEN ar.status='I' THEN 1 ELSE 0 END) as I,
                 SUM(CASE WHEN ar.status='S' THEN 1 ELSE 0 END) as S,
                 SUM(CASE WHEN ar.status='A' THEN 1 ELSE 0 END) as A"
            )
            ->join('attendance_sessions s', 's.id = ar.attendance_session_id')
            ->join('students st', 'st.id = ar.student_id')
            ->where('s.academic_year_id', $yearId);

        if (!empty($start))      $b->where('s.date >=', $start);
        if (!empty($end))        $b->where('s.date <=', $end);
        if (!empty($classId))    $b->where('s.class_id', $classId);
        if (!empty($subjectId))  $b->where('s.subject_id', $subjectId);

        return $b->groupBy('st.id')->orderBy('st.name', 'ASC');
    }

    public function index()
    {
        $db     = db_connect();
        $yearId = YearService::currentId();

        // === Dropdown kelas: filter tahun aktif, fallback kalau kosong (seperti halaman Absensi)
        $classes = $db->table('classes')->select('id,name,academic_year_id')
            ->where('academic_year_id', $yearId)
            ->orderBy('name', 'ASC')->get()->getResultArray();

        $notice = null;
        if (!$classes) {
            $classes = $db->table('classes')->select('id,name')
                ->orderBy('name', 'ASC')->get()->getResultArray();
            $notice  = 'Tidak ditemukan kelas untuk tahun ajaran aktif. Menampilkan semua kelas.';
        }

        $subjects = $db->table('subjects')->select('id,name')
            ->orderBy('name', 'ASC')->get()->getResultArray();

        $q = [
            'start'      => (string) ($this->request->getGet('start') ?? ''),
            'end'        => (string) ($this->request->getGet('end') ?? ''),
            'class_id'   => (string) ($this->request->getGet('class_id') ?? ''),
            'subject_id' => (string) ($this->request->getGet('subject_id') ?? ''),
        ];

        // === Jangan tampilkan data bila belum ada filter apa pun
        $hasFilter = ($q['start'] !== '' || $q['end'] !== '' || $q['class_id'] !== '' || $q['subject_id'] !== '');
        $rows = [];

        if ($hasFilter && $yearId) {
            $rows = $this->buildRecapQuery(
                $db,
                (int)$yearId,
                $q['start'],
                $q['end'],
                $q['class_id'] !== '' ? (int)$q['class_id'] : null,
                $q['subject_id'] !== '' ? (int)$q['subject_id'] : null
            )->get()->getResultArray();

            // === Tambah kolom total & rate berbobot ===
            // (dukung kunci lowercase atau UPPERCASE agar kompatibel)
            $set = $this->getSettings(['weight_h', 'weight_i', 'weight_s', 'weight_a', 'weight_H', 'weight_I', 'weight_S', 'weight_A']);
            $wH = (float)($set['weight_h'] ?? $set['weight_H'] ?? 1.0);
            $wI = (float)($set['weight_i'] ?? $set['weight_I'] ?? 0.9);
            $wS = (float)($set['weight_s'] ?? $set['weight_S'] ?? 0.9);
            $wA = (float)($set['weight_a'] ?? $set['weight_A'] ?? 0.0);

            foreach ($rows as &$r) {
                $H = (int)$r['H'];
                $I = (int)$r['I'];
                $S = (int)$r['S'];
                $A = (int)$r['A'];
                $meetings = $H + $I + $S + $A;
                $earned   = $H * $wH + $I * $wI + $S * $wS + $A * $wA;
                $max      = $meetings * $wH;

                $r['total'] = $meetings;
                $r['rate']  = $max > 0 ? round($earned / $max * 100, 2) : 0.0;
            }
            unset($r);
        }
        return view('reports/index', [
            'classes'  => $classes,
            'subjects' => $subjects,
            'q'        => $q,
            'rows'     => $rows,
            'notice'   => $notice,
            'title' => "Rekap Kehadiran"
        ]);
    }


    public function exportCsv()
    {
        $db       = db_connect();
        $yearId   = YearService::currentId();
        $start    = (string) $this->request->getGet('start');
        $end      = (string) $this->request->getGet('end');
        $classId  = $this->request->getGet('class_id');
        $classId   = ($classId === '' ? null : (int)$classId);
        $subjectId = $this->request->getGet('subject_id');
        $subjectId = ($subjectId === '' ? null : (int)$subjectId);

        $rows = $this->buildRecapQuery($db, (int)$yearId, $start, $end, $classId, $subjectId)
            ->get()->getResultArray();

        $csv = "name,H,I,S,A,total,rate\n";

        // Bobot dari settings (default: H=1, I=0.5, S=0.5, A=0)
        $set = $this->getSettings(['weight_h','weight_i','weight_s','weight_a','weight_H','weight_I','weight_S','weight_A']);
        $wH = (float)($set['weight_h'] ?? $set['weight_H'] ?? 1.0);
        $wI = (float)($set['weight_i'] ?? $set['weight_I'] ?? 0.9);
        $wS = (float)($set['weight_s'] ?? $set['weight_S'] ?? 0.9);
        $wA = (float)($set['weight_a'] ?? $set['weight_A'] ?? 0.0);

        $csv = "name,H,I,S,A,total,percent\n";

        foreach ($rows as $r) {
            $H = (int)$r['H']; $I = (int)$r['I']; $S = (int)$r['S']; $A = (int)$r['A'];
            $meetings = $H + $I + $S + $A;
            $earned   = $H*$wH + $I*$wI + $S*$wS + $A*$wA;
            $max      = $meetings * $wH;
            $rate     = $max > 0 ? round($earned / $max * 100, 2) : 0.0;

            $csv .= sprintf("%s,%d,%d,%d,%d,%d,%.2f\n",
                $r['student_name'], $H,$I,$S,$A, $meetings, $rate);
        }

        return $this->response
            ->setHeader('Content-Type', 'text/csv')
            ->setHeader('Content-Disposition', 'attachment; filename="rekap-kehadiran.csv"')
            ->setBody($csv);
    }

    public function exportPdf()
    {
        $db       = db_connect();
        $yearId   = YearService::currentId();
        $start    = (string) $this->request->getGet('start');
        $end      = (string) $this->request->getGet('end');
        $classId  = $this->request->getGet('class_id');
        $classId   = ($classId === '' ? null : (int)$classId);
        $subjectId = $this->request->getGet('subject_id');
        $subjectId = ($subjectId === '' ? null : (int)$subjectId);

        // settings: nama sekolah, logo, format tanggal, bobot
        $set = $this->getSettings(['school_name', 'school_logo', 'date_format', 'weight_H', 'weight_I', 'weight_S', 'weight_A']);
        $schoolName  = $set['school_name'] ?? '';
        $schoolLogo  = $set['school_logo'] ?? '';           // contoh: 'uploads/logo.png' (relatif terhadap public/)
        $dateFormat  = $set['date_format'] ?? 'd/m/Y';
        $wH = (float)($set['weight_h'] ?? $set['weight_H'] ?? 1.0);
        $wI = (float)($set['weight_i'] ?? $set['weight_I'] ?? 0.9);
        $wS = (float)($set['weight_s'] ?? $set['weight_S'] ?? 0.9);
        $wA = (float)($set['weight_a'] ?? $set['weight_A'] ?? 0.0);

        $rows = $this->buildRecapQuery($db, (int)$yearId, $start, $end, $classId, $subjectId)
            ->get()->getResultArray();

        // hitung total & rate + siapkan logo sebagai data URI agar aman di Dompdf
        $out = [];
        foreach ($rows as $r) {
            $H = (int)$r['H']; $I = (int)$r['I']; $S = (int)$r['S']; $A = (int)$r['A'];
            $meetings = $H + $I + $S + $A;
            $earned   = $H*$wH + $I*$wI + $S*$wS + $A*$wA;
            $max      = $meetings * $wH;
            $rate     = $max > 0 ? round($earned / $max * 100, 2) : 0.0;

            $out[] = [
                'name' => $r['name'],
                'H'    => $H,
                'I'    => $I,
                'S'    => $S,
                'A'    => $A,
                'rate' => $rate,
            ];
        }

        $logoData = '';
        $full = FCPATH . ltrim($schoolLogo, '/');
        if (is_file($full)) {
            $mime = mime_content_type($full) ?: 'image/png';
            $logoData = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($full));
        }

        // format tgl sesuai setting
        $fmtStart = $start ? date($dateFormat, strtotime($start)) : '-';
        $fmtEnd   = $end   ? date($dateFormat, strtotime($end))   : '-';

        $html = view('reports/pdf', [
            'rows'        => $out,
            'start'       => $fmtStart,
            'end'         => $fmtEnd,
            'schoolName'  => $schoolName,
            'schoolLogo'  => $logoData,   // sudah data-uri
        ]);

        $opts = new Options();
        $opts->set('isRemoteEnabled', true);
        $opts->set('isHtml5ParserEnabled', true);

        $dompdf = new Dompdf($opts);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="rekap-kehadiran.pdf"')
            ->setBody($dompdf->output());
    }
}
