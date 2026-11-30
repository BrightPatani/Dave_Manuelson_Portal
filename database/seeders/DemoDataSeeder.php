<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Enums\Section;
use App\Enums\TermName;
use App\Models\SchoolClass;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeacherAssignment;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        SessionTerm::firstOrCreate(
            ['session' => '2026/2027', 'term' => TermName::First->value],
            ['is_active' => true]
        );

        $primarySubjects = [
            ['English Language', 'ENG-P'], ['Mathematics', 'MTH-P'],
            ['Basic Science', 'BSC-P'], ['Social Studies', 'SST-P'],
            ['Christian Religious Studies', 'CRS-P'], ['Computer Studies', 'CMP-P'],
        ];
        foreach ($primarySubjects as [$name, $code]) {
            Subject::create(['name' => $name, 'code' => $code, 'section' => 'primary']);
        }

        $secondarySubjects = [
            ['English Language', 'ENG-S'], ['Mathematics', 'MTH-S'],
            ['Physics', 'PHY-S'], ['Chemistry', 'CHM-S'],
            ['Biology', 'BIO-S'], ['Economics', 'ECO-S'],
            ['Government', 'GOV-S'], ['Civic Education', 'CIV-S'],
        ];
        $secondarySubjectModels = [];
        foreach ($secondarySubjects as [$name, $code]) {
            $secondarySubjectModels[] = Subject::create(['name' => $name, 'code' => $code, 'section' => 'secondary']);
        }

        $primaryClasses = [];
        foreach (range(1, 6) as $n) {
            $primaryClasses[] = SchoolClass::create(['name' => "Primary $n", 'section' => Section::Primary]);
        }

        $secondaryClasses = [];
        foreach (['JSS 1', 'JSS 2', 'JSS 3', 'SS 1', 'SS 2', 'SS 3'] as $name) {
            $secondaryClasses[] = SchoolClass::create(['name' => $name, 'section' => Section::Secondary]);
        }

        foreach ($primaryClasses as $i => $class) {
            $teacher = User::factory()->create([
                'name' => fake()->name(),
                'email' => 'primary' . ($i + 1) . '@school.test',
            ]);
            $teacher->assignRole(RoleName::PrimaryClassTeacher->value);
            $class->update(['class_teacher_id' => $teacher->id]);
        }

        foreach ($secondarySubjectModels as $i => $subject) {
            $teacher = User::factory()->create([
                'name' => fake()->name(),
                'email' => 'secondary' . ($i + 1) . '@school.test',
            ]);
            $teacher->assignRole(RoleName::SecondarySubjectTeacher->value);

            foreach ($secondaryClasses as $class) {
                TeacherAssignment::create([
                    'user_id' => $teacher->id,
                    'school_class_id' => $class->id,
                    'subject_id' => $subject->id,
                ]);
            }
        }

        $counter = 1;
        foreach (array_merge($primaryClasses, $secondaryClasses) as $class) {
            Student::factory()
                ->count(125)
                ->state(function () use ($class, &$counter) {
                    return [
                        'admission_number' => sprintf('STU/2026/%04d', $counter++),
                        'school_class_id' => $class->id,
                    ];
                })
                ->create();
        }
    }
}