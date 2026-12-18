<?php

namespace Tests\Feature\Admin;

use App\Models\TeacherAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsSchool;
use Tests\TestCase;

class AssignmentRulesTest extends TestCase
{
    use RefreshDatabase, BuildsSchool;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seedRoles();
    }

    public function test_reassigning_a_subject_moves_access_to_the_new_teacher(): void
    {
        $class = $this->secondaryClass();
        $subject = $this->subject('PHY-S', 'secondary');
        $old = $this->secondaryTeacher();
        $new = $this->secondaryTeacher();
        $this->assign($old, $class, $subject);

        $url = route('teacher.classes.subject', [$class, $subject]);

        $this->actingAs($old)->get($url)->assertOk();
        $this->actingAs($new)->get($url)->assertForbidden();

        $this->actingAs($this->admin())
            ->put(route('admin.assignments.update-class', $class), ['teachers' => [$subject->id => $new->id]])
            ->assertRedirect();

        $this->actingAs($old)->get($url)->assertForbidden();
        $this->actingAs($new)->get($url)->assertOk();
    }

    public function test_bulk_assign_creates_replaces_and_leaves_unchanged(): void
    {
        $a = $this->secondaryClass('JSS 1');
        $b = $this->secondaryClass('JSS 2');
        $physics = $this->subject('PHY-S', 'secondary');
        $first = $this->secondaryTeacher();
        $second = $this->secondaryTeacher();
        $url = route('admin.assignments.bulk');

        $this->actingAs($this->admin());

        $payload = fn ($teacher) => [
            'teacher_id' => $teacher->id,
            'subject_id' => $physics->id,
            'class_ids' => [$a->id, $b->id],
        ];

        $this->post($url, $payload($first))->assertSessionHas('status');
        $this->assertStringContainsString('2 new', session('status'));
        $this->assertSame(2, TeacherAssignment::where('user_id', $first->id)->count());

        $this->post($url, $payload($first));
        $this->assertStringContainsString('2 unchanged', session('status'));

        $this->post($url, $payload($second));
        $this->assertStringContainsString('2 replaced', session('status'));
        $this->assertSame(0, TeacherAssignment::where('user_id', $first->id)->count());
        $this->assertSame(2, TeacherAssignment::where('user_id', $second->id)->count());
        $this->assertSame(2, TeacherAssignment::count());
    }

    public function test_bulk_assign_rejects_primary_classes(): void
    {
        $primary = $this->primaryClass();
        $subject = $this->subject('PHY-S', 'secondary');
        $teacher = $this->secondaryTeacher();

        $this->actingAs($this->admin())
            ->post(route('admin.assignments.bulk'), [
                'teacher_id' => $teacher->id,
                'subject_id' => $subject->id,
                'class_ids' => [$primary->id],
            ])
            ->assertSessionHasErrors('teacher_id');

        $this->assertSame(0, TeacherAssignment::count());
    }

    public function test_bulk_assign_rejects_a_primary_teacher(): void
    {
        $jss = $this->secondaryClass();
        $subject = $this->subject('PHY-S', 'secondary');
        $primaryTeacher = $this->primaryTeacher();

        $this->actingAs($this->admin())
            ->post(route('admin.assignments.bulk'), [
                'teacher_id' => $primaryTeacher->id,
                'subject_id' => $subject->id,
                'class_ids' => [$jss->id],
            ])
            ->assertSessionHasErrors('teacher_id');

        $this->assertSame(0, TeacherAssignment::count());
    }

    public function test_bulk_assign_rejects_a_primary_only_subject(): void
    {
        $jss = $this->secondaryClass();
        $primaryOnly = $this->subject('ENG-P', 'primary');
        $teacher = $this->secondaryTeacher();

        $this->actingAs($this->admin())
            ->post(route('admin.assignments.bulk'), [
                'teacher_id' => $teacher->id,
                'subject_id' => $primaryOnly->id,
                'class_ids' => [$jss->id],
            ])
            ->assertSessionHasErrors('teacher_id');

        $this->assertSame(0, TeacherAssignment::count());
    }

    public function test_the_class_assignment_page_rejects_a_primary_class(): void
    {
        $primary = $this->primaryClass();

        $this->actingAs($this->admin())
            ->put(route('admin.assignments.update-class', $primary), ['teachers' => []])
            ->assertNotFound();
    }

    public function test_class_assignment_rejects_an_unknown_subject(): void
    {
        $jss = $this->secondaryClass();
        $teacher = $this->secondaryTeacher();

        $this->actingAs($this->admin())
            ->put(route('admin.assignments.update-class', $jss), ['teachers' => [999999 => $teacher->id]])
            ->assertSessionHasErrors('teachers');

        $this->assertSame(0, TeacherAssignment::count());
    }

    public function test_class_teachers_can_be_assigned_and_cleared(): void
    {
        $a = $this->primaryClass('Primary 1');
        $b = $this->primaryClass('Primary 2');
        $teacher = $this->primaryTeacher();

        $this->actingAs($this->admin())
            ->put(route('admin.class-teachers.update'), ['teachers' => [$a->id => $teacher->id, $b->id => '']])
            ->assertSessionHasNoErrors();

        $this->assertSame($teacher->id, $a->fresh()->class_teacher_id);
        $this->assertNull($b->fresh()->class_teacher_id);

        $this->put(route('admin.class-teachers.update'), ['teachers' => [$a->id => '', $b->id => '']]);

        $this->assertNull($a->fresh()->class_teacher_id);
    }

    public function test_one_teacher_cannot_take_two_primary_classes(): void
    {
        $a = $this->primaryClass('Primary 1');
        $b = $this->primaryClass('Primary 2');
        $teacher = $this->primaryTeacher();

        $this->actingAs($this->admin())
            ->put(route('admin.class-teachers.update'), ['teachers' => [$a->id => $teacher->id, $b->id => $teacher->id]])
            ->assertSessionHasErrors('teachers');

        $this->assertNull($a->fresh()->class_teacher_id);
        $this->assertNull($b->fresh()->class_teacher_id);
    }

    public function test_only_primary_teachers_can_be_class_teachers(): void
    {
        $a = $this->primaryClass();
        $secondary = $this->secondaryTeacher();

        $this->actingAs($this->admin())
            ->put(route('admin.class-teachers.update'), ['teachers' => [$a->id => $secondary->id]])
            ->assertSessionHasErrors("teachers.{$a->id}");

        $this->assertNull($a->fresh()->class_teacher_id);
    }
}