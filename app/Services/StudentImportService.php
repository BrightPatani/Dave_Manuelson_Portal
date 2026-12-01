<?php

namespace App\Services;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\UploadLog;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentImportService
{
    public const MAX_ROWS = 5000;

    public const REQUIRED_HEADINGS = ['admission_number', 'full_name', 'class'];

    // Returns a problem description, or null when the file looks usable.
    public function checkShape(Collection $rows): ?string
    {
        if ($rows->isEmpty()) {
            return 'The file has no student rows. Put the headings in row 1 and the students from row 2.';
        }

        $headings = $rows->first()->keys()->all();
        $missing = array_diff(self::REQUIRED_HEADINGS, $headings);

        if ($missing) {
            return 'Missing column heading(s): ' . implode(', ', $missing)
                . '. Row 1 must contain these headings: ' . implode(', ', self::REQUIRED_HEADINGS) . '.';
        }

        if ($rows->count() > self::MAX_ROWS) {
            return 'The file has more than ' . self::MAX_ROWS . ' rows. Split it into smaller files.';
        }

        return null;
    }

    public function run(Collection $rows, User $user, string $filename): UploadLog
    {
        $classIds = SchoolClass::all()
            ->mapWithKeys(fn (SchoolClass $class) => [mb_strtolower(trim($class->name)) => $class->id])
            ->all();

        $valid = [];
        $errors = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2; // row 1 holds the headings

            $admission = strtoupper(trim((string) ($row['admission_number'] ?? '')));
            $name = preg_replace('/\s+/', ' ', trim((string) ($row['full_name'] ?? '')));
            $className = trim((string) ($row['class'] ?? ''));

            if ($admission === '' && $name === '' && $className === '') {
                continue; // blank row
            }

            $reasons = [];

            if ($admission === '') {
                $reasons[] = 'admission number is missing';
            } elseif (strlen($admission) > 50 || ! preg_match('/^[A-Z0-9\/\-_.]+$/', $admission)) {
                $reasons[] = 'admission number may only contain letters, numbers and / - _ . with no spaces (50 characters at most)';
            } elseif (isset($valid[$admission])) {
                $reasons[] = 'Duplicate of row ' . $valid[$admission]['row'] . ' in this file';
            }

            if ($name === '') {
                $reasons[] = 'Full name is missing';
            } elseif (mb_strlen($name) > 255) {
                $reasons[] = 'Full name is longer than 255 characters';
            }

            $classId = $classIds[mb_strtolower($className)] ?? null;
            if ($className === '') {
                $reasons[] = 'Class is missing';
            } elseif (! $classId) {
                $reasons[] = 'Class "' . $className . '" does not exist';
            }

            if ($reasons) {
                $errors[] = $this->error($line, $admission, $name, $className, implode('; ', $reasons));
                continue;
            }

            $valid[$admission] = [
                'row' => $line,
                'admission_number' => $admission,
                'full_name' => $name,
                'school_class_id' => $classId,
                'class' => $className,
            ];
        }

        // Skip admission numbers that are already in the database.
        $existing = [];
        foreach (array_chunk(array_keys($valid), 500) as $chunk) {
            Student::whereIn('admission_number', array_map('strval', $chunk))
                ->pluck('admission_number')
                ->each(function ($admission) use (&$existing) {
                    $existing[strtoupper($admission)] = true;
                });
        }

        foreach (array_keys($existing) as $admission) {
            if (isset($valid[$admission])) {
                $item = $valid[$admission];
                $errors[] = $this->error(
                    $item['row'], $item['admission_number'], $item['full_name'], $item['class'],
                    'This admission number already exists in the system'
                );
                unset($valid[$admission]);
            }
        }

        usort($errors, fn ($a, $b) => $a['row'] <=> $b['row']);

        $now = now();
        DB::transaction(function () use ($valid, $now) {
            foreach (array_chunk(array_values($valid), 500) as $chunk) {
                Student::insert(array_map(fn ($item) => [
                    'admission_number' => $item['admission_number'],
                    'full_name' => $item['full_name'],
                    'school_class_id' => $item['school_class_id'],
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ], $chunk));
            }
        });

        return UploadLog::create([
            'user_id' => $user->id,
            'type' => 'students',
            'filename' => $filename,
            'rows_imported' => count($valid),
            'rows_failed' => count($errors),
            'errors' => $errors ?: null,
        ]);
    }

    private function error(int $row, string $admission, string $name, string $class, string $reason): array
    {
        return [
            'row' => $row,
            'admission_number' => $admission,
            'full_name' => $name,
            'class' => $class,
            'reason' => $reason,
        ];
    }
}