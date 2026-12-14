<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Submission;
use App\Support\SimplePdfExporter;
use App\Support\SimpleXlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    public function exportXlsx(Request $request, Classroom $classroom): Response
    {
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $rows = [['NIM', 'Nama Mahasiswa', 'Tugas', 'Status', 'Nilai', 'Catatan Feedback']];
        foreach ($this->buildGradeRecords($classroom) as $rec) {
            $rows[] = [
                $rec['nim'],
                $rec['name'],
                $rec['assignment'],
                $rec['status'],
                $rec['score'] !== null ? (float) $rec['score'] : '-',
                $rec['feedback'] ?? '-',
            ];
        }

        $binary = SimpleXlsxExporter::generate($rows, 'Rekap Nilai '.$classroom->class_code);
        $filename = 'rekap-nilai-'.Str::slug($classroom->class_code).'.xlsx';

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function exportPdf(Request $request, Classroom $classroom): Response
    {
        abort_unless($classroom->lecturer_id === $request->user()->id, 403);

        $lines = [
            "Kelas: {$classroom->class_code} - {$classroom->name}",
            "Dosen: {$classroom->lecturer->name}",
            'Tanggal Cetak: '.now()->format('d M Y H:i'),
            '',
            sprintf('%-12s | %-22s | %-20s | %-10s | %s', 'NIM', 'Nama', 'Tugas', 'Status', 'Nilai'),
            str_repeat('-', 78),
        ];

        foreach ($this->buildGradeRecords($classroom) as $rec) {
            $lines[] = sprintf(
                '%-12s | %-22s | %-20s | %-10s | %s',
                mb_substr($rec['nim'], 0, 12),
                mb_substr($rec['name'], 0, 22),
                mb_substr($rec['assignment'], 0, 20),
                mb_substr($rec['status'], 0, 10),
                $rec['score'] !== null ? (string) $rec['score'] : '-'
            );
        }

        $binary = SimplePdfExporter::generate('REKAPITULASI NILAI LMS SINAU UNJANI', $lines);
        $filename = 'rekap-nilai-'.Str::slug($classroom->class_code).'.pdf';

        return response($binary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * @return array<int, array{nim: string, name: string, assignment: string, status: string, score: mixed, feedback: ?string}>
     */
    private function buildGradeRecords(Classroom $classroom): array
    {
        $classroom->load(['students', 'assignments.submissions']);
        $records = [];

        foreach ($classroom->assignments as $assignment) {
            $submissions = $assignment->submissions->keyBy('student_id');
            foreach ($classroom->students as $student) {
                /** @var ?Submission $sub */
                $sub = $submissions->get($student->id);
                $records[] = [
                    'nim' => $student->identity_number,
                    'name' => $student->name,
                    'assignment' => $assignment->title,
                    'status' => $sub ? $sub->status : 'Not Submitted',
                    'score' => $sub?->score,
                    'feedback' => $sub?->feedback,
                ];
            }
        }

        return $records;
    }
}
