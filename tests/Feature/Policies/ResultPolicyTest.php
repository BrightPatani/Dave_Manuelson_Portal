<?php

namespace Tests\Feature\Policies;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsSchool;
use Tests\TestCase;

class ResultPolicyTest extends TestCase
{
    use RefreshDatabase, BuildsSchool;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedRoles();
    }

    public function test_teacher_can_view_and_update_an_unpublished_result_in_their_own_class(): void
    {
        $class = $this->primaryClass();
        $teacher = $this->primaryTeacher($class);
        $subject = $this->subject('MTH-P', 'primary');
        $result = $this->makeResult($this->studentIn($class), $subject);

        $this->assertTrue($teacher->can('view', $result));
        $this->assertTrue($teacher->can('update', $result));
    }

    public function test_teacher_cannot_update_a_published_result(): void
    {
        $class = $this->primaryClass();
        $teacher = $this->primaryTeacher($class);
        $subject = $this->subject('MTH-P', 'primary');
        $result = $this->makeResult($this->studentIn($class), $subject, published: true);

        $this->assertTrue($teacher->can('view', $result));
        $this->assertFalse($teacher->can('update', $result));
    }

    public function test_teacher_cannot_reach_another_teachers_results(): void
    {
        // Another primary class.
        $class1 = $this->primaryClass('Primary 1');
        $class2 = $this->primaryClass('Primary 2');
        $teacher1 = $this->primaryTeacher($class1);
        $mathP = $this->subject('MTH-P', 'primary');
        $resultInClass2 = $this->makeResult($this->studentIn($class2), $mathP);

        $this->assertFalse($teacher1->can('view', $resultInClass2));
        $this->assertFalse($teacher1->can('update', $resultInClass2));

        // Same secondary class, but a subject the teacher is not assigned to.
        $jss1 = $this->secondaryClass();
        $physics = $this->subject('PHY-S', 'secondary');
        $chemistry = $this->subject('CHM-S', 'secondary');
        $physicsTeacher = $this->secondaryTeacher();
        $this->assign($physicsTeacher, $jss1, $physics);

        $student = $this->studentIn($jss1);
        $physicsResult = $this->makeResult($student, $physics);
        $chemistryResult = $this->makeResult($student, $chemistry);

        $this->assertTrue($physicsTeacher->can('update', $physicsResult));
        $this->assertFalse($physicsTeacher->can('view', $chemistryResult));
        $this->assertFalse($physicsTeacher->can('update', $chemistryResult));
    }

    public function test_admin_can_update_a_published_result(): void
    {
        $class = $this->primaryClass();
        $result = $this->makeResult($this->studentIn($class), $this->subject('MTH-P', 'primary'), published: true);

        $this->assertTrue($this->admin()->can('update', $result));
    }
}