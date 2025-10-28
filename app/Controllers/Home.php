<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $start = date('Y-m-01');
        $end = date('Y-m-t');
        $sqlSum = <<<'SQL'
            SELECT
                SUM(CASE WHEN ar.status='H' THEN 1 ELSE 0 END) as H,
                SUM(CASE WHEN ar.status='I' THEN 1 ELSE 0 END) as I,
                SUM(CASE WHEN ar.status='S' THEN 1 ELSE 0 END) as S,
                SUM(CASE WHEN ar.status='A' THEN 1 ELSE 0 END) as A
            FROM attendance_records ar
            JOIN attendance_sessions s ON s.id = ar.attendance_session_id
            WHERE s.date BETWEEN :start: AND :end:
        SQL;
        $sum = $db->query($sqlSum, ['start' => $start, 'end' => $end])->getRowArray() ?? ['H' => 0, 'I' => 0, 'S' => 0, 'A' => 0];

        $sqlTop = <<<'SQL'
            SELECT st.name, COUNT(*) as Acount
            FROM attendance_records ar
            JOIN attendance_sessions s ON s.id = ar.attendance_session_id
            JOIN students st ON st.id = ar.student_id
            WHERE ar.status='A' AND s.date BETWEEN :start: AND :end:
            GROUP BY st.id, st.name
            ORDER BY Acount DESC, st.name ASC
            LIMIT 5
        SQL;
        $topA = $db->query($sqlTop, ['start' => $start, 'end' => $end])->getResultArray();
        
        return view('dashboard', ['sum' => $sum, 'topA' => $topA, 'start' => $start, 'end' => $end,'title'    => "Dashboard"]);
    }
}
