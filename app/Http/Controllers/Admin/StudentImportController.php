<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentImportRequest;
use App\Imports\StudentsImport;
use App\Models\UploadLog;
use App\Services\StudentImportService;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class StudentImportController extends Controller
{
    public function create()
    {
        $recent = UploadLog::where('type', 'students')->with('user')->latest()->limit(10)->get();

        return view('admin.students.import', compact('recent'));
    }

    public function store(StudentImportRequest $request, StudentImportService $service)
    {
        $file = $request->file('file');
        $import = new StudentsImport;

        try {
            Excel::import($import, $file);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['file' => 'The file could not be read. Save it again as .csv or .xlsx and retry.']);
        }

        if ($problem = $service->checkShape($import->rows)) {
            return back()->withErrors(['file' => $problem]);
        }

        $log = $service->run(
            $import->rows,
            $request->user(),
            Str::limit($file->getClientOriginalName(), 250, '')
        );

        return redirect()->route('admin.students.import.show', $log)
            ->with('status', 'Import finished.');
    }

    public function show(UploadLog $uploadLog)
    {
        $this->ensureStudentImport($uploadLog);

        return view('admin.students.import-report', ['log' => $uploadLog->load('user')]);
    }

    public function errors(UploadLog $uploadLog)
    {
        $this->ensureStudentImport($uploadLog);

        return response()->streamDownload(function () use ($uploadLog) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['row', 'admission_number', 'full_name', 'class', 'reason'], ',', '"', '');

            foreach ($uploadLog->errors ?? [] as $e) {
                fputcsv($out, [
                    $e['row'],
                    $this->csvSafe($e['admission_number']),
                    $this->csvSafe($e['full_name']),
                    $this->csvSafe($e['class']),
                    $e['reason'],
                ], ',', '"', '');
            }

            fclose($out);
        }, 'student-import-errors-' . $uploadLog->id . '.csv', ['Content-Type' => 'text/csv']);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['admission_number', 'full_name', 'class'], ',', '"', '');
            fputcsv($out, ['STU/2027/0001', 'Oghenero Efe', 'Primary 1'], ',', '"', '');
            fputcsv($out, ['STU/2027/0002', 'Obaro Eloho', 'JSS 1'], ',', '"', '');
            fclose($out);
        }, 'students-template.csv', ['Content-Type' => 'text/csv']);
    }

    private function ensureStudentImport(UploadLog $log): void
    {
        abort_unless($log->type === 'students', 404);
    }

    // Stops spreadsheet programs from running cells that start with = + - @ as formulas.
    private function csvSafe(?string $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}