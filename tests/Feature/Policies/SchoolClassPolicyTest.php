<?php

namespace Tests\Feature\Policies;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsSchool;
use Tests\TestCase;

class SchoolClassPolicyTest extends TestCase
{
    use RefreshDatabase, BuildsSchool;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_primary_teacher_can_view_only_their_own_class(): void
    {
        $own = $this->primaryClass('Primary 1');
        $other = $this->primaryClass('Primary 2');
        $secondary = $this->secondaryClass();
        $teacher = $this->primaryTeacher($own);

        $this->assertTrue($teacher->can('viewStudents', $own));
        $this->assertFalse($teacher->can('viewStudents', $other));
        $this->assertFalse($teacher->can('viewStudents', $secondary));
    }

    public function test_primary_teacher_enters_results_only_for_primary_subjects_in_own_class(): void
    {
        $own = $this->primaryClass('Primary 1');
        $other = $this->primaryClass('Primary 2');
        $teacher = $this->primaryTeacher($own);

        $primarySubject = $this->subject('MTH-P', 'primary');
        $sharedSubject = $this->subject('ENG', 'both');
        $secondaryOnly = $this->subject('PHY-S', 'secondary');

        $this->assertTrue($teacher->can('enterResults', [$own, $primarySubject]));
        $this->assertTrue($teacher->can('enterResults', [$own, $sharedSubject]));
        $this->assertFalse($teacher->can('enterResults', [$own, $secondaryOnly]));
        $this->assertFalse($teacher->can('enterResults', [$other, $primarySubject]));
    }

    public function test_secondary_teacher_enters_results_only_for_assigned_class_and_subject(): void
    {
        $jss1 = $this->secondaryClass('JSS 1');
        $jss2 = $this->secondaryClass('JSS 2');
        $physics = $this->subject('PHY-S', 'secondary');
        $chemistry = $this->subject('CHM-S', 'secondary');
        $teacher = $this->secondaryTeacher();
        $this->assign($teacher, $jss1, $physics);

        $this->assertTrue($teacher->can('enterResults', [$jss1, $physics]));
        $this->assertFalse($teacher->can('enterResults', [$jss1, $chemistry])); // same class, other subject
        $this->assertFalse($teacher->can('enterResults', [$jss2, $physics]));   // same subject, other class
    }

    public function test_secondary_teacher_can_view_only_classes_they_are_assigned_to(): void
    {
        $jss1 = $this->secondaryClass('JSS 1');
        $jss2 = $this->secondaryClass('JSS 2');
        $primary = $this->primaryClass();
        $teacher = $this->secondaryTeacher();
        $this->assign($teacher, $jss1, $this->subject('PHY-S', 'secondary'));

        $this->assertTrue($teacher->can('viewStudents', $jss1));
        $this->assertFalse($teacher->can('viewStudents', $jss2));
        $this->assertFalse($teacher->can('viewStudents', $primary));
    }

    public function test_the_role_must_match_the_class_section(): void
    {
        $subject = $this->subject('ENG', 'both');

        // A secondary teacher wrongly recorded as a primary class teacher.
        $primary = $this->primaryClass();
        $secondaryTeacher = $this->secondaryTeacher();
        $primary->update(['class_teacher_id' => $secondaryTeacher->id]);

        $this->assertFalse($secondaryTeacher->can('viewStudents', $primary));
        $this->assertFalse($secondaryTeacher->can('enterResults', [$primary, $subject]));

        // A primary teacher wrongly given an assignment in a secondary class.
        $jss = $this->secondaryClass();
        $primaryTeacher = $this->primaryTeacher();
        $this->assign($primaryTeacher, $jss, $subject);

        $this->assertFalse($primaryTeacher->can('viewStudents', $jss));
        $this->assertFalse($primaryTeacher->can('enterResults', [$jss, $subject]));
    }

    public function test_removing_an_assignment_removes_access_immediately(): void
    {
        $class = $this->secondaryClass();
        $subject = $this->subject('PHY-S', 'secondary');
        $teacher = $this->secondaryTeacher();
        $assignment = $this->assign($teacher, $class, $subject);

        $this->assertTrue($teacher->can('enterResults', [$class, $subject]));

        $assignment->delete();

        $this->assertFalse($teacher->can('enterResults', [$class, $subject]));
        $this->assertFalse($teacher->can('viewStudents', $class));
    }

    public function test_disabled_teachers_are_denied_everything(): void
    {
        $primary = $this->primaryClass();
        $jss = $this->secondaryClass();
        $subject = $this->subject('ENG', 'both');

        $primaryTeacher = $this->primaryTeacher($primary);
        $secondaryTeacher = $this->secondaryTeacher();
        $this->assign($secondaryTeacher, $jss, $subject);

        $primaryTeacher->update(['is_active' => false]);
        $secondaryTeacher->update(['is_active' => false]);

        $this->assertFalse($primaryTeacher->can('viewStudents', $primary));
        $this->assertFalse($primaryTeacher->can('enterResults', [$primary, $subject]));
        $this->assertFalse($secondaryTeacher->can('viewStudents', $jss));
        $this->assertFalse($secondaryTeacher->can('enterResults', [$jss, $subject]));
    }

    public function test_admin_can_do_everything_unless_disabled(): void
    {
        $primary = $this->primaryClass();
        $jss = $this->secondaryClass();
        $subject = $this->subject('ENG', 'both');
        $admin = $this->admin();

        $this->assertTrue($admin->can('viewStudents', $primary));
        $this->assertTrue($admin->can('viewStudents', $jss));
        $this->assertTrue($admin->can('enterResults', [$primary, $subject]));
        $this->assertTrue($admin->can('enterResults', [$jss, $subject]));

        $admin->update(['is_active' => false]);

        $this->assertFalse($admin->can('viewStudents', $primary));
    }
}