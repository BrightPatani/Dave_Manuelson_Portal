<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Enums\Section;
use App\Enums\SubjectSection;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssignmentService
{
    // Saves one class's subject-to-teacher choices. Only subjects present in the input are touched.
    public function syncClass(SchoolClass $class, array $teachersBySubject): void
    {
        $subjects = $this->secondarySubjects()->keyBy('id');
        $teacherIds = $this->secondaryTeacherIds();

        foreach ($teachersBySubject as $subjectId => $teacherId) {
            $badSubject = ! $subjects->has((int) $subjectId);
            $badTeacher = filled($teacherId) && ! in_array((int) $teacherId, $teacherIds, true);

            if ($badSubject || $badTeacher) {
                throw ValidationException::withMessages([
                    'teachers' => 'One or more choices are not valid. Reload the page and try again.',
                ]);
            }
        }

        DB::transaction(function () use ($class, $subjects, $teachersBySubject) {
            foreach ($subjects as $subject) {
                if (! array_key_exists($subject->id, $teachersBySubject)) {
                    continue;
                }

                $teacherId = $teachersBySubject[$subject->id];

                if (blank($teacherId)) {
                    TeacherAssignment::where('school_class_id', $class->id)
                        ->where('subject_id', $subject->id)
                        ->delete();
                } else {
                    TeacherAssignment::updateOrCreate(
                        ['school_class_id' => $class->id, 'subject_id' => $subject->id],
                        ['user_id' => (int) $teacherId]
                    );
                }
            }
        });
    }

    // Gives one teacher one subject in several secondary classes.
    public function assignToClasses(int $teacherId, int $subjectId, array $classIds): array
    {
        $classIds = array_values(array_unique(array_map('intval', $classIds)));

        $teacherOk = in_array($teacherId, $this->secondaryTeacherIds(), true);
        $subjectOk = $this->secondarySubjects()->contains('id', $subjectId);
        $classes = SchoolClass::where('section', Section::Secondary->value)
            ->whereIn('id', $classIds)
            ->pluck('id');

        if (! $teacherOk || ! $subjectOk || $classes->count() !== count($classIds)) {
            throw ValidationException::withMessages([
                'teacher_id' => 'Choose a secondary subject teacher, a subject taught in secondary, and secondary classes only.',
            ]);
        }

        $created = $replaced = $unchanged = 0;

        DB::transaction(function () use ($teacherId, $subjectId, $classes, &$created, &$replaced, &$unchanged) {
            foreach ($classes as $classId) {
                $existing = TeacherAssignment::where('school_class_id', $classId)
                    ->where('subject_id', $subjectId)
                    ->first();

                if (! $existing) {
                    TeacherAssignment::create([
                        'user_id' => $teacherId,
                        'school_class_id' => $classId,
                        'subject_id' => $subjectId,
                    ]);
                    $created++;
                } elseif ((int) $existing->user_id === $teacherId) {
                    $unchanged++;
                } else {
                    $existing->update(['user_id' => $teacherId]);
                    $replaced++;
                }
            }
        });

        return compact('created', 'replaced', 'unchanged');
    }

    public function secondarySubjects()
    {
        return Subject::whereIn('section', [SubjectSection::Secondary->value, SubjectSection::Both->value])
            ->orderBy('name')
            ->get();
    }

    public function secondaryTeacherIds(): array
    {
        return User::role(RoleName::SecondarySubjectTeacher->value)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }
}